<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(512) 555-0523',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@throttlebench.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0523',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@throttlebench.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0523',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Throttlebench Moto',
            'company_phone' => '(512) 555-0523',
            'company_email' => 'hello@throttlebench.example',
            'whatsapp' => '15125550523',
            'service_area' => 'Austin, Round Rock, San Marcos & Central Texas riders',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Diagnostic Hour', 'sku' => 'MT-DIAG', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Maintenance Package', 'sku' => 'MT-MAIN', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 289, 'stock_qty' => 999],
            ['name' => 'Tire Mount Pair', 'sku' => 'MT-TIRE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Brake Fluid Flush', 'sku' => 'MT-BRK', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'Valve Shim Kit Credit', 'sku' => 'SUP-VLV', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Chain & Sprocket Kit', 'sku' => 'SUP-CHN', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 15],
            ['name' => 'Oil Filter Twin Pack', 'sku' => 'SUP-OIL', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 60],
            ['name' => 'Lift Bay Hour', 'sku' => 'EQ-LIFT', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 45, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Voss', 'email' => 'riley@example.com', 'phone' => '(512) 555-6301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1500 S Lamar'],
            ['name' => 'Dana Cruz', 'email' => 'dana@bartonadv.example', 'phone' => '(512) 555-6310', 'company' => 'Barton ADV Club', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4200 S Congress'],
            ['name' => 'Hector Minh', 'email' => 'ops@roundrockmoto.org', 'phone' => '(512) 555-6399', 'company' => 'Round Rock Moto', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main'],
            ['name' => 'Sage Ortega', 'email' => 'sage.ortega@example.com', 'phone' => '(512) 555-6388', 'company' => null, 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '200 N LBJ'],
            ['name' => 'Quinn Hale', 'email' => 'quinn@hillcountryrides.example', 'phone' => '(512) 555-6377', 'company' => 'Hill Country Rides', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78759', 'address' => '9800 N Lamar'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Diag — idle surge Voss streetbike', 'service_type' => 'diag', 'status' => 'scheduled', 'sq_ft' => 18500, 'quoted_amount' => 125],
            ['customer' => 1, 'title' => 'Valve service — Barton ADV twin', 'service_type' => 'valves', 'status' => 'in_progress', 'sq_ft' => 28600, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Tire mount — Round Rock sport', 'service_type' => 'tires', 'status' => 'quoted', 'sq_ft' => 9200, 'quoted_amount' => 110],
            ['customer' => 3, 'title' => 'Maintenance — Ortega naked', 'service_type' => 'maint', 'status' => 'completed', 'sq_ft' => 12400, 'quoted_amount' => 289, 'final_amount' => 280],
            ['customer' => 4, 'title' => 'Exhaust install — Hill Country Rides', 'service_type' => 'perf', 'status' => 'invoiced', 'sq_ft' => 15400, 'quoted_amount' => 650, 'final_amount' => 650],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Throttlebench ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Drop-off — Riley Voss'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'dropoff',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Ortega maintenance'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Write Diagnostics Before Ordering Parts',
                'excerpt' => 'Codes without context waste weekends.',
                'cover' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1200&q=80',
                'body' => "Throttlebench road-tests and logs findings so Austin riders approve the real fix.",
            ],
            [
                'title' => 'Adventure Bike Intervals for Texas Heat',
                'excerpt' => 'Valves and fluids matter on long miles.',
                'cover' => 'https://images.unsplash.com/photo-1449426468159-d96dbf08f19f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule valve and fluid work against how you actually ride — not just the sticker.",
            ],
            [
                'title' => 'Tire Pressure Specs Belong on the Work Order',
                'excerpt' => 'Wear patterns tell a story.',
                'cover' => 'https://images.unsplash.com/photo-1609630875171-b1321377ee65?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every tire job leaves pressures and notes on your service history.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Bike dies at idle after wash', 'body' => "1. Book diagnostics.
2. Check connectors and ground straps.
3. Test after heat soak.
4. Quote harness or sensor repairs."],
            ['category' => 'issues', 'title' => 'Front tire cups early', 'body' => "Inspect alignment, pressure history, and suspension sag; document before mounting new rubber."],
            ['category' => 'guides', 'title' => 'Drop-off checklist for riders', 'body' => "1. Note symptoms and when they happen.
2. Leave a spare key if possible.
3. Share tire brand prefs.
4. Confirm pickup window."],
            ['category' => 'guides', 'title' => 'From bay to ride-out', 'body' => "Intake.
Diagnose.
Approve.
Parts.
Repair.
Road test.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create work orders.
3. Schedule drop-offs.
4. Track tires and filters.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: work orders, inventory, invoices, scheduling.
Staff: bay status and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Tire SKU shows zero mid-week', 'body' => "Check open WOs holding stock, receive vendor shipments, and adjust qty."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
