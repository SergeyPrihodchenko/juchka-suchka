<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('dogs', function (Blueprint $table) {
            // Проверяем и добавляем отсутствующие колонки
            if (!Schema::hasColumn('dogs', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description');
            }
            
            if (!Schema::hasColumn('dogs', 'show_contacts_immediately')) {
                $table->boolean('show_contacts_immediately')->default(false)->after('owner_email');
            }
            
            if (!Schema::hasColumn('dogs', 'has_vaccinations')) {
                $table->boolean('has_vaccinations')->default(false)->after('is_active');
            }
            
            if (!Schema::hasColumn('dogs', 'has_chip')) {
                $table->boolean('has_chip')->default(false)->after('has_vaccinations');
            }
            
            if (!Schema::hasColumn('dogs', 'pedigree')) {
                $table->string('pedigree')->nullable()->after('has_chip');
            }
            
            if (!Schema::hasColumn('dogs', 'health_certificate')) {
                $table->string('health_certificate')->nullable()->after('pedigree');
            }
            
            if (!Schema::hasColumn('dogs', 'heat_start_date')) {
                $table->date('heat_start_date')->nullable()->after('health_certificate');
            }
            
            if (!Schema::hasColumn('dogs', 'heat_end_date')) {
                $table->date('heat_end_date')->nullable()->after('heat_start_date');
            }
            
            if (!Schema::hasColumn('dogs', 'views_count')) {
                $table->integer('views_count')->default(0)->after('heat_end_date');
            }
        });
    }

    public function down()
    {
        Schema::table('dogs', function (Blueprint $table) {
            $columns = ['is_active', 'show_contacts_immediately', 'has_vaccinations', 
                       'has_chip', 'pedigree', 'health_certificate', 'heat_start_date', 
                       'heat_end_date', 'views_count'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('dogs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};