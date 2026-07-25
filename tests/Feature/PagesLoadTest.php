<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Customer;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesLoadTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (Setting::defaults() as $key => $value) {
            Setting::set($key, $value);
        }

        $this->user = User::factory()->create([
            'email' => 'admin@sharing.test',
        ]);
    }

    public function test_all_guest_and_authenticated_pages_load(): void
    {
        $this->get('/login')->assertOk()->assertSee('المشترك')->assertSee('Sharing');

        $routes = [
            '/',
            '/customers',
            '/customers/create',
            '/contracts',
            '/contracts/create',
            '/installments',
            '/payments',
            '/payments/create',
            '/reports',
            '/activity-logs',
            '/settings',
        ];

        foreach ($routes as $route) {
            $this->actingAs($this->user)->get($route)->assertOk();
        }

        $this->actingAs($this->user)->getJson('/search?q=ab')->assertOk();
    }

    public function test_detail_pages_load_with_sample_data(): void
    {
        $customer = Customer::create([
            'name' => 'عميل تجريبي',
            'phone' => '0500000000',
            'is_active' => true,
        ]);

        $contract = Contract::create([
            'customer_id' => $customer->id,
            'contract_number' => 'CNT-2026-0001',
            'title' => 'عقد تجريبي',
            'total_amount' => 1000,
            'down_payment' => 100,
            'paid_amount' => 100,
            'start_date' => now(),
            'status' => 'active',
            'created_by' => $this->user->id,
        ]);

        $installment = Installment::create([
            'contract_id' => $contract->id,
            'installment_number' => 1,
            'amount' => 900,
            'due_date' => now()->addMonth(),
            'paid_amount' => 0,
            'status' => 'pending',
        ]);

        $payment = Payment::create([
            'contract_id' => $contract->id,
            'installment_id' => $installment->id,
            'customer_id' => $customer->id,
            'amount' => 100,
            'payment_date' => now(),
            'payment_method' => 'cash',
            'recorded_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)->get("/customers/{$customer->id}")->assertOk();
        $this->actingAs($this->user)->get("/customers/{$customer->id}/edit")->assertOk();
        $this->actingAs($this->user)->get("/contracts/{$contract->id}")->assertOk();
        $this->actingAs($this->user)->get("/contracts/{$contract->id}/edit")->assertOk();
        $this->actingAs($this->user)->get("/installments/{$installment->id}")->assertOk();
        $this->actingAs($this->user)->get("/payments/{$payment->id}")->assertOk();
    }

    public function test_branding_assets_exist(): void
    {
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertFileExists(public_path('icons/icon-192.png'));
        $this->assertFileExists(public_path('icons/icon-512.png'));
        $this->assertFileExists(public_path('icons/apple-touch-icon.png'));
        $this->assertFileExists(public_path('splash/iphone-14-pro.png'));
    }

    public function test_pwa_endpoints_are_available(): void
    {
        $this->get('/manifest.webmanifest')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/manifest+json; charset=utf-8')
            ->assertJsonFragment(['short_name' => 'المشترك'])
            ->assertJsonFragment(['display' => 'standalone']);

        $this->get('/offline')->assertOk()->assertSee('غير متصل');

        $this->get('/sw.js')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/javascript; charset=utf-8')
            ->assertSee('sharing-static');
    }
}
