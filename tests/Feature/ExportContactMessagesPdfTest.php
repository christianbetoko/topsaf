<?php

namespace Tests\Feature;

use App\Http\Controllers\Filament\ExportContactMessagesPdfController;
use App\Models\ContactMessage;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExportContactMessagesPdfTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->timestamps();
        });
    }

    public function test_it_returns_a_downloadable_pdf_of_contact_messages(): void
    {
        ContactMessage::query()->create([
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'subject' => 'Demande de renseignements',
            'message' => 'Bonjour, je souhaite en savoir plus.',
        ]);

        $response = app(ExportContactMessagesPdfController::class)();

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertStringContainsString(
            'attachment; filename=messages-contact-',
            $response->headers->get('Content-Disposition'),
        );
    }
}
