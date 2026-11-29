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
                'phone' => '(614) 555-0945',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@isthmusthyroid.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0945',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@isthmusthyroid.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0945',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Isthmus Thyroid Diagnostics',
            'company_phone' => '(614) 555-0945',
            'company_email' => 'hello@isthmusthyroid.example',
            'whatsapp' => '16145550945',
            'service_area' => 'Columbus, Dublin, Westerville & Central Ohio',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Thyroid Ultrasound', 'sku' => 'IT-US', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Lymph-Node Mapping', 'sku' => 'IT-LN', 'category' => 'service', 'unit_cost' => 210, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'FNA Prep Pathway', 'sku' => 'IT-FNA', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'TSH / Free-T4 Panel', 'sku' => 'IT-LAB', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Nodule Surveillance Board', 'sku' => 'IT-SUR', 'category' => 'service', 'unit_cost' => 170, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Endocrinology Result Review', 'sku' => 'IT-REV', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'FNA Kit Pack', 'sku' => 'IT-KIT', 'category' => 'supplies', 'unit_cost' => 24, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Ultrasound Gel Case', 'sku' => 'IT-GEL', 'category' => 'supplies', 'unit_cost' => 16, 'unit_price' => 0, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Ellison', 'email' => 'nora@example.com', 'phone' => '(614) 555-7401', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '100 E Broad St'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@ohioendo.example', 'phone' => '(614) 555-7410', 'company' => 'Ohio Endocrinology', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43212', 'address' => '1492 E Broad St'],
            ['name' => 'Priya Desai', 'email' => 'ops@dublinthyroid.org', 'phone' => '(614) 555-7499', 'company' => 'Dublin Thyroid Group', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '6000 Frantz Rd'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(614) 555-4188', 'company' => null, 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '300 S State St'],
            ['name' => 'Elena Cho', 'email' => 'elena@centralohiohealth.example', 'phone' => '(614) 555-4177', 'company' => 'Central Ohio Health Partners', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43210', 'address' => '410 W 10th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Thyroid US — Ellison', 'service_type' => 'us', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 480],
            ['customer' => 1, 'title' => 'FNA prep — Ohio Endo', 'service_type' => 'fna', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Lab panel — Dublin Thyroid', 'service_type' => 'labs', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 140],
            ['customer' => 3, 'title' => 'Surveillance — Reed', 'service_type' => 'surveil', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 520],
            ['customer' => 4, 'title' => 'Result review — Central Ohio Health', 'service_type' => 'review', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 260, 'final_amount' => 260],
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
                    'notes' => 'Seeded demo job for Isthmus ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'Thyroid US — Ellison'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'exam',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'FNA prep — Ohio Endo'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What to Expect on a Thyroid Ultrasound Visit',
                'excerpt' => 'Neck maps, TI-RADS notes, and checkout.',
                'cover' => 'https://images.unsplash.com/photo-1607613009820-3e0e0e0e0e0e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Isthmus walks Columbus patients through prep so the first ultrasound is not a surprise.",
            ],
            [
                'title' => 'FNA Prep Without Lost Consents',
                'excerpt' => 'Consent boards keep aspiration days honest.',
                'cover' => 'https://images.unsplash.com/photo-1584825486270-8e0e0e0e0e0e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach kit ETAs and publish prep windows.",
            ],
            [
                'title' => 'When Labs Follow a Nodule Map',
                'excerpt' => 'Panels need clear referral notes.',
                'cover' => 'https://images.unsplash.com/photo-1516542076526-8b8e7f0e8e7e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lab jobs publish draw ETAs beside the claim file.",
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
            ['category' => 'issues', 'title' => 'Patient arrives with neck jewelry', 'body' => "1. Pause check-in.
2. Remove jewelry per board.
3. Note on study job.
4. Proceed when clear."],
            ['category' => 'issues', 'title' => 'FNA kit stock low', 'body' => "Confirm open preps holding kits, restock from inventory, escalate if window slips."],
            ['category' => 'guides', 'title' => 'First thyroid ultrasound checklist', 'body' => "1. Wear open-collar clothing.
2. Bring prior imaging.
3. List thyroid meds.
4. Confirm result contact."],
            ['category' => 'guides', 'title' => 'From referral to endocrine review', 'body' => "Referral.
Scheduling.
Ultrasound.
Labs/FNA if needed.
Review.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create study jobs.
3. Schedule US/FNA/labs.
4. Track FNA kits and gel.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: studies, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'FNA kit stock shows zero', 'body' => "Check open preps still holding kits. Restock after count."],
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
