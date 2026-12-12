<?php

namespace Tests\Unit;

use App\Support\QrisRenderer;
use PHPUnit\Framework\TestCase;

class QrisRendererTest extends TestCase
{
    public function test_menghasilkan_svg_qris_tanpa_branding(): void
    {
        $dataUri = QrisRenderer::dataUri('00020101021226670016COM.GOJEK.WWW');

        $this->assertNotNull($dataUri);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $dataUri);

        $svg = base64_decode(substr($dataUri, strpos($dataUri, ',') + 1));

        $this->assertStringContainsString('<svg', $svg);
        $this->assertStringNotContainsString('<text', $svg);
        $this->assertStringNotContainsString('LaundryMap', $svg);
    }

    public function test_payload_kosong_tidak_menghasilkan_qr(): void
    {
        $this->assertNull(QrisRenderer::dataUri(null));
        $this->assertNull(QrisRenderer::dataUri('   '));
    }
}
