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
                'phone' => '(512) 555-0188',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pawfareevents.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0188',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'producers@pawfareevents.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0188',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pawfare Event Studio',
            'company_phone' => '(512) 555-0188',
            'company_email' => 'hello@pawfareevents.example',
            'whatsapp' => '15125550188',
            'service_area' => 'Austin, Round Rock, San Marcos, Cedar Park & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Adoption Day Production', 'sku' => 'EV-DAY', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Pop-up Meet & Greet', 'sku' => 'EV-POP', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Sponsor Booth Package', 'sku' => 'EV-SPN', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Volunteer Grid Setup', 'sku' => 'EV-VOL', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Canopy & Table Kit', 'sku' => 'EQ-CAN', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 85, 'stock_qty' => 30],
            ['name' => 'Signage Pack', 'sku' => 'SUP-SGN', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 60],
            ['name' => 'Water Station Pack', 'sku' => 'SUP-H2O', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 40, 'stock_qty' => 50],
            ['name' => 'Post-Event Report', 'sku' => 'EV-RPT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1400 E 6th St'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@heartlandrescue.org', 'phone' => '(512) 555-3310', 'company' => 'Heartland Rescue', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@trailcitypets.org', 'phone' => '(512) 555-3399', 'company' => 'Trail City Pets', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '100 N LBJ'],
            ['name' => 'Noah Blake', 'email' => 'noah.blake@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 Brushy Creek'],
            ['name' => 'Ava Kim', 'email' => 'ava@oakandpaw.org', 'phone' => '(512) 555-3177', 'company' => 'Oak & Paw Alliance', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '2200 S Lamar'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Saturday adoption day — Zilker', 'service_type' => 'adoption_day', 'status' => 'scheduled', 'sq_ft' => 800, 'quoted_amount' => 1800],
            ['customer' => 1, 'title' => 'Pop-up — Heartland Rescue', 'service_type' => 'popup', 'status' => 'in_progress', 'sq_ft' => 200, 'quoted_amount' => 650],
            ['customer' => 2, 'title' => 'Sponsor booth — Trail City', 'service_type' => 'sponsor', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 320],
            ['customer' => 3, 'title' => 'Volunteer grid — Cedar Park', 'service_type' => 'volunteers', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 240, 'final_amount' => 240],
            ['customer' => 4, 'title' => 'Permit coord — city park', 'service_type' => 'permits', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 420, 'final_amount' => 410],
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
                    'notes' => 'Seeded demo job for Pawfare ERP.',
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
            ['title' => 'Site walk — Zilker adoption'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Volunteer briefing — Heartland'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'briefing',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Shade and Water Beat Fancy Flyers',
                'excerpt' => 'Texas heat ends adoption days early when logistics ignore comfort.',
                'cover' => 'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pawfare plans canopy and water stations before marketing creatives.",
            ],
            [
                'title' => 'Volunteer Briefings That Actually Stick',
                'excerpt' => 'Role cards beat shouted instructions at 8am.',
                'cover' => 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We print role cards tied to the shift grid so new volunteers know their zone.",
            ],
            [
                'title' => 'What Sponsors Want in a Post-Event Report',
                'excerpt' => 'Impressions and thank-yous — with numbers that match the day.',
                'cover' => 'https://images.unsplash.com/photo-1415369629372-26f2fe60c467?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP logs feed reports so boards are not guessing from photos alone.",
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
            ['category' => 'issues', 'title' => 'Permit delayed three days before event', 'body' => "1. Confirm alternate venue window.
2. Update the job schedule.
3. Notify sponsors.
4. Reissue load-in times."],
            ['category' => 'issues', 'title' => 'Volunteer no-shows at noon', 'body' => "Activate relief roster, merge quiet zones, and log hours for the report."],
            ['category' => 'guides', 'title' => 'Shelter prep checklist for adoption day', 'body' => "1. Confirm animal list.
2. Pack paperwork kits.
3. Assign leads.
4. Share site map."],
            ['category' => 'guides', 'title' => 'From deposit to post-event report', 'body' => "Deposit.
Site walk.
Permits.
Shift grid.
Event day.
Report & invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add shelter partners.
2. Create an event job.
3. Schedule walkthroughs.
4. Track booth kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: events, inventory, invoices, scheduling.
Staff: field ops and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Canopy kit shows zero mid-season', 'body' => "Return kits from closed events. Adjust stock after count. Check open jobs holding equipment."],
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
