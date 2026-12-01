<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table) {
                $table->increments('id');
                $table->string('supplier_name', 200);
                $table->string('contact_person', 150);
                $table->string('email', 191);
                $table->string('phone_number', 30);
                $table->string('location', 255);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('hardware_items')) {
            Schema::create('hardware_items', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('supplier_id');
                $table->string('item_name', 200);
                $table->enum('category', [
                    'Sensor',
                    'Microcontroller',
                    'Fertigation',
                    'Network',
                    'Machinery',
                ]);
                $table->text('specifications');
                $table->decimal('unit_cost', 12, 2)->default(0);
                $table->unsignedSmallInteger('lead_time_days')->default(7);
                $table->timestamps();
                $table->foreign('supplier_id')
                    ->references('id')
                    ->on('suppliers')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        }

        if (! Schema::hasTable('contractors')) {
            Schema::create('contractors', function (Blueprint $table) {
                $table->increments('id');
                $table->string('company_name', 200);
                $table->string('registration_no', 100)->unique();
                $table->string('contact_person', 150);
                $table->string('email', 191);
                $table->string('phone_number', 30);
                $table->text('address');
                $table->decimal('performance_rating', 3, 1)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->increments('id');
                $table->string('project_title', 255);
                $table->string('client_agency', 200);
                $table->date('start_date');
                $table->date('end_date');
                $table->decimal('budget', 15, 2)->default(0);
                $table->enum('status', ['Planning', 'Active', 'On Hold', 'Completed', 'Cancelled'])
                    ->default('Planning');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('contractor_projects')) {
            Schema::create('contractor_projects', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('contractor_id');
                $table->unsignedInteger('project_id');
                $table->string('role_assigned', 150);
                $table->decimal('contract_value', 15, 2)->default(0);
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['contractor_id', 'project_id'], 'uq_contractor_project');
                $table->foreign('contractor_id')
                    ->references('id')
                    ->on('contractors')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
                $table->foreign('project_id')
                    ->references('id')
                    ->on('projects')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        // These tables are shared with the existing PHP installation and must not be dropped by rollback.
    }
};
