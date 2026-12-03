
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the section submission histories table.
     */
    public function up(): void
    {
        Schema::create('section_submission_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('section_submission_id')
                ->constrained('section_submissions')
                ->cascadeOnDelete();

            $table->foreignId('actor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('previous_status')->nullable();
            $table->string('new_status');
            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index('new_status');
        });
    }

    /**
     * Drop the section submission histories table.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_submission_histories');
    }
};
