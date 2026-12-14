<?php

namespace App\Livewire;

use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.customer')]
#[Title('Cari Laundry — LaundryMap')]
class LaundrySearch extends Component
{
    use WithPagination;

    #[Url(as: 'lokasi', except: '')]
    public string $location = '';

    /**
     * @var array<int, string>
     */
    #[Url(as: 'layanan', except: [])]
    public array $selectedServices = [];

    #[Url(as: 'sort', except: '')]
    public string $sort = '';

    #[Url(as: 'status', except: '')]
    public string $status = '';

    #[Url(as: 'max_harga', except: 0)]
    public int $maxPrice = 0;

    public int $minPriceOption = 2000;

    public int $maxPriceOption = 15000;

    public function mount(): void
    {
        [$this->minPriceOption, $this->maxPriceOption] = $this->kiloanPriceRange();

        if ($this->maxPrice <= 0) {
            $this->maxPrice = $this->maxPriceOption;
        }

        $this->maxPrice = max(
            $this->minPriceOption,
            min($this->maxPrice, $this->maxPriceOption),
        );
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['location', 'selectedServices', 'sort', 'status', 'maxPrice'], true)) {
            $this->resetPage();
        }
    }

    public function search(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $sort): void
    {
        $this->sort = $sort;
        $this->resetPage();
    }

    public function removeService(string $service): void
    {
        $this->selectedServices = collect($this->selectedServices)
            ->reject(fn (string $item): bool => $item === $service)
            ->values()
            ->all();

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->location = '';
        $this->selectedServices = [];
        $this->sort = '';
        $this->status = '';
        $this->maxPrice = $this->maxPriceOption;
        $this->resetPage();
    }

    public function render()
    {
        $activeServices = Service::query()
            ->withoutGlobalScope('tenant')
            ->where('status', 'Aktif')
            ->get(['tenant_id', 'name', 'price']);

        $serviceFilters = $activeServices
            ->groupBy('name')
            ->map(fn (Collection $group, string $name): array => [
                'name' => $name,
                'count' => $group->pluck('tenant_id')->unique()->count(),
            ])
            ->sortBy('name')
            ->values();

        $activeServiceScope = function (Builder $query): void {
            $query->withoutGlobalScope('tenant')->where('status', 'Aktif');
        };

        $baseQuery = Tenant::query()
            ->where('status', 'Aktif')
            ->when($this->location !== '', function (Builder $query): void {
                $term = '%'.$this->location.'%';

                $query->where(function (Builder $nested) use ($term): void {
                    $nested->where('name', 'like', $term)
                        ->orWhere('address', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($this->selectedServices !== [], function (Builder $query): void {
                $query->whereHas('services', function (Builder $relation): void {
                    $relation->withoutGlobalScope('tenant')
                        ->where('status', 'Aktif')
                        ->whereIn('name', $this->selectedServices);
                });
            })
            ->when($this->maxPrice < $this->maxPriceOption, function (Builder $query): void {
                $query->whereHas('services', function (Builder $relation): void {
                    $relation->withoutGlobalScope('tenant')
                        ->where('status', 'Aktif')
                        ->where('unit', 'kg')
                        ->where('price', '<=', $this->maxPrice);
                });
            })
            ->when($this->status === '24jam', fn (Builder $query) => $query->whereRaw('MOD(id, 4) = 0'));

        if ($this->status === 'buka') {
            $baseQuery->where('is_open', true);
        }

        $mapTenants = Tenant::query()
            ->where('status', 'Aktif')
            ->withMin(['services as min_price' => $activeServiceScope], 'price')
            ->get()
            ->filter(fn (Tenant $tenant): bool => $tenant->hasCoordinates())
            ->values();

        $tenants = (clone $baseQuery)
            ->with([
                'services' => function (HasMany $query): void {
                    $query->withoutGlobalScope('tenant')
                        ->where('status', 'Aktif')
                        ->orderBy('price')
                        ->select(['id', 'tenant_id', 'name', 'price', 'unit', 'estimated_duration']);
                },
            ])
            ->withCount([
                'services as active_services_count' => $activeServiceScope,
            ])
            ->withMin(['services as min_price' => $activeServiceScope], 'price')
            ->when($this->sort === 'price', fn (Builder $query) => $query->orderBy('min_price'))
            ->when($this->sort === 'rating', fn (Builder $query) => $query->orderByDesc('active_services_count'))
            ->when(! in_array($this->sort, ['price', 'rating'], true), fn (Builder $query) => $query->orderBy('name'))
            ->paginate(6);

        return view('livewire.laundry-search', [
            'tenants' => $tenants,
            'mapTenants' => $mapTenants,
            'serviceFilters' => $serviceFilters,
            'areaName' => $this->location !== '' ? $this->location : 'Banyuwangi',
        ]);
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function kiloanPriceRange(): array
    {
        $prices = Service::query()
            ->withoutGlobalScope('tenant')
            ->where('status', 'Aktif')
            ->where('unit', 'kg')
            ->pluck('price')
            ->map(fn ($price): float => (float) $price)
            ->filter(fn (float $price): bool => $price > 0);

        if ($prices->isEmpty()) {
            return [2000, 15000];
        }

        $min = (int) (floor($prices->min() / 500) * 500);
        $max = (int) (ceil($prices->max() / 500) * 500);

        return [$min, max($max, $min + 500)];
    }
}
