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
                'phone' => '(503) 555-0263',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vaultbeam.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0263',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@vaultbeam.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0263',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vaultbeam Gymnastics',
            'company_phone' => '(503) 555-0263',
            'company_email' => 'hello@vaultbeam.example',
            'whatsapp' => '15035550263',
            'service_area' => 'Portland, Beaverton, Gresham & metro Oregon',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Rec Class Monthly', 'sku' => 'GY-REC', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Preschool Tumbling Monthly', 'sku' => 'GY-PRE', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Team Tuition Monthly', 'sku' => 'GY-TEAM', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 265, 'stock_qty' => 999],
            ['name' => 'Open Gym Drop-In', 'sku' => 'GY-OPEN', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Birthday Party Block', 'sku' => 'GY-BDAY', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 325, 'stock_qty' => 999],
            ['name' => 'Private Lesson Hour', 'sku' => 'GY-PRIV', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Grip Chalk Pack', 'sku' => 'SUP-CHALK', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 80],
            ['name' => 'Beam Tape Roll', 'sku' => 'SUP-TAPE', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 11, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Ortiz', 'email' => 'hannah@example.com', 'phone' => '(503) 555-7301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '4120 SE Hawthorne'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@beavertonpta.example', 'phone' => '(503) 555-7310', 'company' => 'Beaverton PTA', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4500 SW Watson'],
            ['name' => 'Ava Brooks', 'email' => 'ops@greshamteam.org', 'phone' => '(503) 555-7399', 'company' => 'Gresham Team Parent', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '1333 NW Eastman'],
            ['name' => 'Leo Park', 'email' => 'leo.park@example.com', 'phone' => '(503) 555-7388', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '2800 SE Holgate'],
            ['name' => 'Mia Santos', 'email' => 'mia@rosecitycorp.example', 'phone' => '(503) 555-7377', 'company' => 'Rose City Corp', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '100 NW Couch'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Rec class — Ortiz family', 'service_type' => 'recclass', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 145],
            ['customer' => 1, 'title' => 'Team track — Beaverton PTA athlete', 'service_type' => 'team', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 265],
            ['customer' => 2, 'title' => 'Birthday party — Gresham Team Parent', 'service_type' => 'birthday', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 325],
            ['customer' => 3, 'title' => 'Open gym — Park drop-in', 'service_type' => 'opengym', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 25, 'final_amount' => 25],
            ['customer' => 4, 'title' => 'Private lesson block — Rose City Corp gift', 'service_type' => 'private', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 300, 'final_amount' => 300],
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
                    'notes' => 'Seeded demo job for Vaultbeam ERP.',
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
            ['title' => 'Class trial — Hannah Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'trial',
                'starts_at' => now()->addDays(1)->setTime(16, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Meet fee consult — Beaverton PTA'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Cap Rec Classes Without Guesswork',
                'excerpt' => 'Coach ratios beat vibes.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vaultbeam publishes caps so Portland families know if a waitlist is real.",
            ],
            [
                'title' => 'Team Meet Fees Belong on the Family Invoice',
                'excerpt' => 'Travel dues without surprise texts.',
                'cover' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Meet fees attach to the athlete account before the bus leaves.",
            ],
            [
                'title' => 'Open Gym Windows That Publish Early',
                'excerpt' => 'Pit time needs a clock.',
                'cover' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80',
                'body' => "We post capacity so Saturday mornings stay orderly.",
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
            ['category' => 'issues', 'title' => 'Athlete skipped a skill progression', 'body' => "1. Review checkpoint notes.
2. Schedule private focus.
3. Update class placement.
4. Notify family."],
            ['category' => 'issues', 'title' => 'Open gym over capacity', 'body' => "Close online booking, offer next window, and log the overflow."],
            ['category' => 'guides', 'title' => 'First-day class checklist', 'body' => "1. Leotard or athletic wear.
2. Hair secured.
3. Water bottle.
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From trial to team enrollment', 'body' => "Trial.
Evaluation.
Offer.
Tuition setup.
Meet calendar."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create enrollments.
3. Schedule classes.
4. Track chalk and grips.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: enrollments, inventory, invoices, scheduling.
Staff: class notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Tuition count disagrees with class roster', 'body' => "Reconcile active enrollments in Projects, remove dropped athletes, and recount."],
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
