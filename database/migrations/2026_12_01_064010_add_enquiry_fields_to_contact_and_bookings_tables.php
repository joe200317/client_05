<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('contact_messages', 'city')) {
                $table->string('city', 120)->nullable()->after('phone');
            }

            if (! Schema::hasColumn('contact_messages', 'preferred_mode')) {
                $table->string('preferred_mode', 120)->nullable()->after('topic');
            }
        });

        Schema::table('session_bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('session_bookings', 'phone')) {
                $table->string('phone', 40)->nullable()->after('email');
            }

            if (! Schema::hasColumn('session_bookings', 'preferred_date')) {
                $table->date('preferred_date')->nullable()->after('program');
            }

            if (! Schema::hasColumn('session_bookings', 'consultation_mode')) {
                $table->string('consultation_mode', 80)->nullable()->after('timing');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (Schema::hasColumn('contact_messages', 'city')) {
                $table->dropColumn('city');
            }

            if (Schema::hasColumn('contact_messages', 'preferred_mode')) {
                $table->dropColumn('preferred_mode');
            }
        });

        Schema::table('session_bookings', function (Blueprint $table) {
            $columns = collect(['phone', 'preferred_date', 'consultation_mode'])
                ->filter(fn (string $column) => Schema::hasColumn('session_bookings', $column))
                ->values()
                ->all();

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
