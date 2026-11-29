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
                'phone' => '(843) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wakesprintjets.com'],
            [
                'name' => 'Cameron Blake',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dock@wakesprintjets.com'],
            [
                'name' => 'Jade Ortega',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'WakeSprint Jet Rentals',
            'company_phone' => '(843) 555-0188',
            'company_email' => 'hello@wakesprintjets.com',
            'whatsapp' => '18435550188',
            'service_area' => 'Myrtle Beach, North Myrtle Beach & Grand Strand',
            'tax_rate' => '8.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'WaveRunner Hourly Rate', 'sku' => 'JS-HR-01', 'category' => 'rental', 'unit_cost' => 40, 'unit_price' => 119, 'stock_qty' => 999],
            ['name' => 'Half-Day Ski Package', 'sku' => 'JS-HD-01', 'category' => 'rental', 'unit_cost' => 90, 'unit_price' => 289, 'stock_qty' => 999],
            ['name' => 'Guided Tour Seat', 'sku' => 'JS-TR-01', 'category' => 'tour', 'unit_cost' => 55, 'unit_price' => 149, 'stock_qty' => 999],
            ['name' => 'Beginner Lesson Add-on', 'sku' => 'JS-LS-01', 'category' => 'lesson', 'unit_cost' => 20, 'unit_price' => 59, 'stock_qty' => 999],
            ['name' => 'Life Jacket Day Use', 'sku' => 'JS-LJ-01', 'category' => 'gear', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'GoPro Mount Rental', 'sku' => 'JS-GP-01', 'category' => 'gear', 'unit_cost' => 5, 'unit_price' => 25, 'stock_qty' => 18],
            ['name' => 'Group Party Block (4 skis)', 'sku' => 'JS-GP4-1', 'category' => 'rental', 'unit_cost' => 280, 'unit_price' => 799, 'stock_qty' => 999],
            ['name' => 'Dock Delivery Fee', 'sku' => 'JS-DL-01', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Aiden Brooks', 'email' => 'aiden@example.com', 'phone' => '(843) 555-3301', 'company' => null, 'city' => 'Myrtle Beach', 'state' => 'SC', 'zip' => '29577', 'address' => '1200 N Ocean Blvd'],
            ['name' => 'Maya Chen', 'email' => 'maya@strandhotels.com', 'phone' => '(843) 555-3310', 'company' => 'Strand Hotels Concierge', 'city' => 'Myrtle Beach', 'state' => 'SC', 'zip' => '29572', 'address' => '9800 Queensway Blvd'],
            ['name' => 'Luis Romero', 'email' => 'luis.romero@example.com', 'phone' => '(910) 555-3399', 'company' => null, 'city' => 'North Myrtle Beach', 'state' => 'SC', 'zip' => '29582', 'address' => '2100 Highway 17'],
            ['name' => 'Harper Diaz', 'email' => 'harper@coastalbach.com', 'phone' => '(843) 555-3188', 'company' => 'Coastal Bachelor Co.', 'city' => 'Surfside Beach', 'state' => 'SC', 'zip' => '29575', 'address' => '15 Surfside Dr'],
            ['name' => 'Noah Ellis', 'email' => 'noah.ellis@example.com', 'phone' => '(843) 555-3177', 'company' => null, 'city' => 'Myrtle Beach', 'state' => 'SC', 'zip' => '29579', 'address' => '3500 Forestbrook Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Hourly ski — Saturday AM window', 'service_type' => 'hourly', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 119],
            ['customer' => 1, 'title' => 'Hotel group — 4 ski party block', 'service_type' => 'group', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 799],
            ['customer' => 2, 'title' => 'Guided coastal tour — 2 riders', 'service_type' => 'tour', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 298],
            ['customer' => 3, 'title' => 'Beginner lesson + hourly', 'service_type' => 'lesson', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 178, 'final_amount' => 178],
            ['customer' => 4, 'title' => 'Half-day package — afternoon', 'service_type' => 'half_day', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 289, 'final_amount' => 289],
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
                    'notes' => 'Seeded demo jet ski rental for WakeSprint ERP. sq_ft stores unit count proxy.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.00 / 100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.08, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.08, 2) : 0,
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
            ['title' => 'Launch brief — Brooks hourly'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'rental',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Group block — Strand Hotels'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'group',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'First Time on a Jet Ski in Myrtle Beach?',
                'excerpt' => 'Briefing basics, no-wake zones, and how WakeSprint keeps new riders safe.',
                'cover' => 'https://images.unsplash.com/photo-1600026453346-a76540c222bc?auto=format&fit=crop&w=1400&q=80',
                'body' => 'Arrive hydrated, wear the provided jacket, and listen through the dock briefing. WakeSprint covers throttle control, docking, and what to do if you fall.

Choose morning windows when winds are lighter — Grand Strand afternoons can chop up fast.',
            ],
            [
                'title' => 'Hourly vs Half-Day: Which Window Fits?',
                'excerpt' => 'Match your group energy and hotel schedule to the right rental block.',
                'cover' => 'https://images.unsplash.com/photo-1621335829175-95f437384d7c?auto=format&fit=crop&w=1400&q=80',
                'body' => 'Hourly slots are perfect for first rides. Half-day packages suit groups who want fuel top-offs and more water time without rushing back for checkout.',
            ],
            [
                'title' => 'Why Guided Tours Beat Random Beach Stands',
                'excerpt' => 'Radio contact, paced routes, and photo stops along the Grand Strand.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1400&q=80',
                'body' => 'A WakeSprint guide keeps the pod together, chooses calmer water, and handles radio check-ins so nobody wanders into busy boat lanes alone.',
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
            ['category' => 'issues', 'title' => 'Ski returns with low fuel mid-window', 'body' => '1. Radio dock for escort.
2. Switch to spare unit if available.
3. Log fuel anomaly on the rental job.
4. Adjust next briefing for range expectations.'],
            ['category' => 'issues', 'title' => 'Customer missed launch window', 'body' => 'Offer next open slot same day when fleet allows. Note no-show on the appointment and keep the deposit policy clear in Settings.'],
            ['category' => 'guides', 'title' => 'Rider eligibility checklist', 'body' => 'Confirm age rules, photo ID, signed waiver, life jacket fit, and sobriety policy before handover keys.'],
            ['category' => 'guides', 'title' => 'Pre-launch fleet checklist', 'body' => 'Fuel, bilge, kill switch, lanyard, soft grips, and radio test — then photo the unit hour meter.'],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => 'Login at /admin with admin@example.com / password.
1. Add customers.
2. Create rental jobs.
3. Schedule launch appointments.
4. Track fleet inventory.
5. Invoice and record payments.
6. Use AI Studio for blog drafts.
7. Update Settings for phone, WhatsApp, tax.'],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => 'Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: dock-facing records and appointment updates.'],
            ['category' => 'troubleshoot', 'title' => 'Fleet stock shows zero but skis are docked', 'body' => 'Check open rentals still holding units. Return gear on completed projects. Adjust stock_qty after physical count.'],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => 'Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache.'],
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