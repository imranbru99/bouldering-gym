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
                'phone' => '(503) 555-0240',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cruxnest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0240',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@cruxnest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0240',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cruxnest Bouldering',
            'company_phone' => '(503) 555-0240',
            'company_email' => 'hello@cruxnest.example',
            'whatsapp' => '15035550240',
            'service_area' => 'Portland, Beaverton, Gresham & inner Eastside',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Rental Approach Shoes', 'sku' => 'BOULD-SHOE-R', 'category' => 'rental', 'unit_cost' => 16, 'unit_price' => 7, 'stock_qty' => 55],
            ['name' => 'Liquid Chalk Bottle', 'sku' => 'RETAIL-LCHALK', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 120],
            ['name' => 'Crash Pad Cleaner Case', 'sku' => 'OPS-PAD-CLEAN', 'category' => 'ops', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 10],
            ['name' => 'Hold Screw Assortment', 'sku' => 'SET-SCREW-200', 'category' => 'setting', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 15],
            ['name' => 'Circuit Tag Pack', 'sku' => 'SET-TAG-50', 'category' => 'setting', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Day Pass Band', 'sku' => 'OPS-PASS-1', 'category' => 'ops', 'unit_cost' => 1, 'unit_price' => 0, 'stock_qty' => 400],
            ['name' => 'Youth Clinic Seat', 'sku' => 'SVC-YOUTH-1', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Board Block Seat', 'sku' => 'SVC-BOARD-1', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ivy Chen', 'email' => 'ivy@pdxclimbclub.example', 'phone' => '(503) 555-4701', 'company' => 'PDX Climb Club', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '123 NW 11th Ave'],
            ['name' => 'Sam Rivera', 'email' => 'sam@beavertonrec.example', 'phone' => '(503) 555-4710', 'company' => 'Beaverton Rec', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '12350 SW 5th St'],
            ['name' => 'Nora Blake', 'email' => 'nora.eastside@example.com', 'phone' => '(503) 555-4799', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '2200 SE Hawthorne Blvd'],
            ['name' => 'Kai Thompson', 'email' => 'kai@greshamoutdoors.example', 'phone' => '(503) 555-4488', 'company' => 'Gresham Outdoors', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '1333 NW Eastman Pkwy'],
            ['name' => 'Jules Park', 'email' => 'jules@nwartshouse.example', 'phone' => '(503) 555-4477', 'company' => 'NW Arts House', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '1830 NW 18th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Climb club community night', 'service_type' => 'community', 'status' => 'scheduled', 'sq_ft' => 50, 'quoted_amount' => 750],
            ['customer' => 1, 'title' => 'Beaverton youth clinic series', 'service_type' => 'youth', 'status' => 'in_progress', 'sq_ft' => 16, 'quoted_amount' => 1760],
            ['customer' => 2, 'title' => 'Board blocks — rain week', 'service_type' => 'board', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 336],
            ['customer' => 3, 'title' => 'Day pass weekend rush', 'service_type' => 'day_pass', 'status' => 'completed', 'sq_ft' => 95, 'quoted_amount' => 1900, 'final_amount' => 1850],
            ['customer' => 4, 'title' => 'Shoe rental — Arts House', 'service_type' => 'rental', 'status' => 'invoiced', 'sq_ft' => 20, 'quoted_amount' => 140, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Cruxnest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Community night setup — PDX Climb'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'event_setup',
                'starts_at' => now()->addDays(1)->setTime(17, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Youth clinic — Beaverton Rec'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Publishing Boulder Reset Themes',
                'excerpt' => 'Circuits with a calendar.',
                'cover' => 'https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cruxnest posts themes so Portland climbers plan rainy weeks.",
            ],
            [
                'title' => 'Board Blocks Without Crowds',
                'excerpt' => 'Timers beat elbows.',
                'cover' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1200&q=80',
                'body' => "Capacity-limited board hours keep training honest.",
            ],
            [
                'title' => 'Pad Care Between Sessions',
                'excerpt' => 'Clean pads climb better.',
                'cover' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pad cycles are logged like any other inventory task.",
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
            ['category' => 'issues', 'title' => 'Crash pad tear mid-evening', 'body' => "1. Rope off the lane.
2. Swap spare pad.
3. Tag for repair.
4. Log inventory adjust."],
            ['category' => 'issues', 'title' => 'Board over capacity', 'body' => "Close walk-ups, enforce timers, offer next block."],
            ['category' => 'guides', 'title' => 'Reset night checklist', 'body' => "1. Strip holds.
2. Clean wall.
3. Set circuit.
4. Publish theme."],
            ['category' => 'guides', 'title' => 'From day pass to membership', 'body' => "Orient.
Climb.
Offer membership.
Invoice.
Assign guest credits."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add climbers.
2. Create sessions.
3. Schedule clinics.
4. Track shoes and holds.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sessions, inventory, invoices, scheduling.
Staff: desk notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero rental shoes', 'body' => "Return shoes from bins. Adjust after size count. Check open clinics."],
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
