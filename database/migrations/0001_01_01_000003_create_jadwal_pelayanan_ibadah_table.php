<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelayanan_ibadah', function (Blueprint $table): void {
            $table->id();
            $table->string('month', 7)->index();
            $table->longText('update_note')->nullable();
            $table->unsignedTinyInteger('week_index')->default(0);
            $table->date('service_date');
            $table->date('training_date')->nullable();

            foreach ([
                'stage_manager',
                'lw',
                'singer',
                'keyboard',
                'bass',
                'gitar',
                'drum',
                'soundman',
                'video_mixer_streaming_camera',
                'lighting',
                'operator',
            ] as $columnPrefix) {
                for ($slot = 1; $slot <= 4; $slot++) {
                    $table->string($columnPrefix.'_'.$slot.'_name', 120)->nullable();
                }
            }

            for ($customRole = 1; $customRole <= 4; $customRole++) {
                $table->string('custom_role_'.$customRole.'_label', 120)->nullable();
                for ($slot = 1; $slot <= 4; $slot++) {
                    $table->string('custom_role_'.$customRole.'_assignee_'.$slot.'_name', 120)->nullable();
                }
            }

            $table->timestamps();
            $table->unique(['month', 'week_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelayanan_ibadah');
    }
};
