<?php

namespace Tests\Feature;

use App\Models\Contractor;
use App\Models\HardwareItem;
use App\Models\Project;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MkrSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_database_counts_and_recent_items(): void
    {
        $supplier = $this->createSupplier();
        $this->createHardwareItem($supplier, 'Water Flow Sensor');
        $this->createContractor();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Water Flow Sensor')
            ->assertSee('Hardware Items')
            ->assertSee('Active Contractors');
    }

    public function test_hardware_can_be_created_updated_and_filtered(): void
    {
        $supplier = $this->createSupplier();

        $this->post(route('hardware.store'), [
            'item_name' => 'Soil Sensor',
            'supplier_id' => $supplier->id,
            'category' => 'Sensor',
            'specifications' => 'I2C interface',
            'unit_cost' => '120.50',
            'lead_time_days' => 14,
        ])->assertRedirect(route('hardware.index'));

        $item = HardwareItem::query()->where('item_name', 'Soil Sensor')->firstOrFail();
        $this->assertDatabaseHas('hardware_items', [
            'id' => $item->id,
            'unit_cost' => '120.50',
        ]);

        $this->put(route('hardware.update', $item), [
            'item_name' => 'Soil Sensor Pro',
            'supplier_id' => $supplier->id,
            'category' => 'Sensor',
            'specifications' => 'Updated interface',
            'unit_cost' => '150.00',
            'lead_time_days' => 10,
        ])->assertRedirect(route('hardware.index'));

        $this->get(route('hardware.index', ['q' => 'Soil Sensor Pro', 'category' => 'Sensor']))
            ->assertOk()
            ->assertSee('Soil Sensor Pro')
            ->assertDontSee('Water Flow Sensor');
    }

    public function test_contractors_can_be_created_updated_and_filtered(): void
    {
        $this->post(route('contractors.store'), [
            'company_name' => 'New Contractor',
            'registration_no' => 'NEW-REG-001',
            'contact_person' => 'Aminah Binti Ali',
            'email' => 'aminah@example.test',
            'phone_number' => '0123456789',
            'address' => 'Alor Setar',
            'performance_rating' => '4.5',
        ])->assertRedirect(route('contractors.index'));

        $contractor = Contractor::query()->where('registration_no', 'NEW-REG-001')->firstOrFail();

        $this->put(route('contractors.update', $contractor), [
            'company_name' => 'Updated Contractor',
            'registration_no' => 'NEW-REG-001',
            'contact_person' => 'Aminah Binti Ali',
            'email' => 'aminah@example.test',
            'phone_number' => '0123456789',
            'address' => 'Alor Setar',
            'performance_rating' => '4.8',
        ])->assertRedirect(route('contractors.index'));

        $this->get(route('contractors.index', ['q' => 'Updated Contractor', 'min_rating' => '4.5']))
            ->assertOk()
            ->assertSee('Updated Contractor')
            ->assertSee('aminah@example.test');
    }

    public function test_contractors_with_project_history_cannot_be_deleted(): void
    {
        $contractor = $this->createContractor();
        $project = Project::create([
            'project_title' => 'Smart Greenhouse',
            'client_agency' => 'MARDI',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'budget' => 100000,
            'status' => 'Active',
        ]);

        $contractor->projects()->attach($project->id, [
            'role_assigned' => 'Installation',
            'contract_value' => 50000,
            'remarks' => 'In progress',
        ]);

        $this->delete(route('contractors.destroy', $contractor))
            ->assertRedirect(route('contractors.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('contractors', ['id' => $contractor->id]);
        $this->get(route('contractors.index', ['history_id' => $contractor->id]))
            ->assertOk()
            ->assertSee('Smart Greenhouse')
            ->assertSee('Installation');
    }

    private function createSupplier(): Supplier
    {
        return Supplier::create([
            'supplier_name' => 'Test Supplier',
            'contact_person' => 'Test Contact',
            'email' => 'supplier@example.test',
            'phone_number' => '0123456789',
            'location' => 'Kedah',
        ]);
    }

    private function createHardwareItem(Supplier $supplier, string $name): HardwareItem
    {
        return HardwareItem::create([
            'supplier_id' => $supplier->id,
            'item_name' => $name,
            'category' => 'Sensor',
            'specifications' => 'Test specifications',
            'unit_cost' => 50,
            'lead_time_days' => 7,
        ]);
    }

    private function createContractor(): Contractor
    {
        return Contractor::create([
            'company_name' => 'Test Contractor',
            'registration_no' => 'TEST-'.uniqid(),
            'contact_person' => 'Test Contact',
            'email' => 'contractor-'.uniqid().'@example.test',
            'phone_number' => '0123456789',
            'address' => 'Kedah',
            'performance_rating' => 4.5,
        ]);
    }
}
