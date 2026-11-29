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
                'phone' => '(612) 555-0913',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northgrovevet.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0913',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@northgrovevet.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0913',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northgrove Veterinary Hospitals',
            'company_phone' => '(612) 555-0913',
            'company_email' => 'hello@northgrovevet.example',
            'whatsapp' => '16125550913',
            'service_area' => 'Minneapolis, St. Paul, Bloomington & Twin Cities metro locations',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wellness Exam Visit', 'sku' => 'NG-WELL', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 78, 'stock_qty' => 999],
            ['name' => 'Soft Tissue Surgery Day', 'sku' => 'NG-SURG', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Dental Cleaning Visit', 'sku' => 'NG-DENT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Urgent Triage Slot', 'sku' => 'NG-URG', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Chronic Recheck Visit', 'sku' => 'NG-CHR', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Vaccine Pack — Canine Core', 'sku' => 'NG-VAX', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 120],
            ['name' => 'IV Fluid Kit', 'sku' => 'NG-IV', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Surgical Instrument Tray Day', 'sku' => 'NG-TRAY', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 16],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Olson', 'email' => 'maya@example.com', 'phone' => '(612) 555-4701', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55405', 'address' => '1800 Lyndale Ave S'],
            ['name' => 'Chris Berg', 'email' => 'chris@lakeside.example', 'phone' => '(651) 555-4710', 'company' => 'Lakeside Kennels', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '400 W 7th St'],
            ['name' => 'Ava Lind', 'email' => 'ops@twinpaw.org', 'phone' => '(952) 555-4799', 'company' => 'Twinpaw Rescue', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7900 Penn Ave S'],
            ['name' => 'Ethan Park', 'email' => 'ethan.park@example.com', 'phone' => '(612) 555-4188', 'company' => null, 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '5000 France Ave'],
            ['name' => 'Grace Nguyen', 'email' => 'grace@metrohr.example', 'phone' => '(763) 555-4177', 'company' => 'Metro HR Co', 'city' => 'Plymouth', 'state' => 'MN', 'zip' => '55441', 'address' => '3400 Vicksburg Ln'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wellness — Olson canine', 'service_type' => 'wellness', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 78],
            ['customer' => 1, 'title' => 'Surgery — Lakeside Kennels', 'service_type' => 'surgery', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 1780],
            ['customer' => 2, 'title' => 'Dental — Twinpaw Rescue', 'service_type' => 'dental', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 1260],
            ['customer' => 3, 'title' => 'Urgent triage — Park feline', 'service_type' => 'urgent', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 145, 'final_amount' => 145],
            ['customer' => 4, 'title' => 'Chronic thyroid — Metro HR pet', 'service_type' => 'chronic', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Northgrove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Wellness — Olson Minneapolis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Surgery pre-op — Lakeside'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Shared Charts Matter Across Campuses',
                'excerpt' => 'Pets should not restart history at every desk.',
                'cover' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northgrove keeps wellness and surgery notes on one patient ID across Twin Cities locations.",
            ],
            [
                'title' => 'Surgery Boards That Reduce Wait Anxiety',
                'excerpt' => 'OR slots need visible status.',
                'cover' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log consent, labs, and recovery campus before induction.",
            ],
            [
                'title' => 'Urgent Triage Without Lost Notes',
                'excerpt' => 'Acuity belongs on the case file.',
                'cover' => 'https://images.unsplash.com/photo-1560743641-3914f2c45636?auto=format&fit=crop&w=1200&q=80',
                'body' => "Triage transfers attach vitals so the receiving campus is ready.",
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
            ['category' => 'issues', 'title' => 'Pet record missing after campus transfer', 'body' => "1. Search patient ID.
2. Confirm microchip.
3. Sync chart from origin campus.
4. Log transfer note."],
            ['category' => 'issues', 'title' => 'Surgery slot delayed', 'body' => "Update OR board, WhatsApp owner, and move recovery campus if needed."],
            ['category' => 'guides', 'title' => 'First multi-location visit checklist', 'body' => "1. Bring prior records.
2. Confirm preferred campus.
3. Note allergies.
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From booking to discharge', 'body' => "Schedule.
Intake.
Exam/surgery.
Pharmacy.
Discharge notes.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create visit cases.
3. Schedule appointments.
4. Track meds and trays.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: clinic-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Vaccine stock shows zero but fridge has product', 'body' => "Check open visits holding packs. Reconcile after physical count. Adjust stock_qty."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
