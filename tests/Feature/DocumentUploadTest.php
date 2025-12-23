<?php

namespace Tests\Feature;

use App\Livewire\Documents\Upload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;
    
    
    public function test_can_upload_document()
    {
        Storage::fake('local'); // Mock storage

        $user = User::factory()->create();

        $file = UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf');

        Livewire::actingAs($user)
            ->test(Upload::class)
            ->set('file', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();
            
        // Assert file exists in DB?
        $this->assertDatabaseHas('documents', [
            'original_filename' => 'document.pdf',
            'user_id' => $user->id,
        ]);
    }
}
