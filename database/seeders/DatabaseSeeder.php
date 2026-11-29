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
                'phone' => '(404) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ledgerlineest.com'],
            [
                'name' => 'Jordan Ellis',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'estimator@ledgerlineest.com'],
            [
                'name' => 'Morgan Chen',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ledgerline Estimating',
            'company_phone' => '(404) 555-0187',
            'company_email' => 'hello@ledgerlineest.com',
            'whatsapp' => '14045550187',
            'service_area' => 'Atlanta, Marietta, Decatur, Sandy Springs & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Standard Takeoff Package (per sheet)', 'sku' => 'TKF-STD-S', 'category' => 'takeoff', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 500, 'unit' => 'sheet'],
            ['name' => 'Rush Takeoff Package (per sheet)', 'sku' => 'TKF-RUSH-S', 'category' => 'takeoff', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 200, 'unit' => 'sheet'],
            ['name' => 'CSI Division 03 Concrete Estimate', 'sku' => 'CSI-D03', 'category' => 'csi', 'unit_cost' => 120, 'unit_price' => 285, 'stock_qty' => 40, 'unit' => 'job'],
            ['name' => 'CSI Division 09 Finishes Package', 'sku' => 'CSI-D09', 'category' => 'csi', 'unit_cost' => 95, 'unit_price' => 220, 'stock_qty' => 55, 'unit' => 'job'],
            ['name' => 'Value Engineering Review (hour)', 'sku' => 'VE-HR', 'category' => 've', 'unit_cost' => 45, 'unit_price' => 110, 'stock_qty' => 80, 'unit' => 'hour'],
            ['name' => 'VE Alternates Worksheet Bundle', 'sku' => 'VE-BNDL', 'category' => 've', 'unit_cost' => 60, 'unit_price' => 145, 'stock_qty' => 30, 'unit' => 'project'],
            ['name' => 'Bid-Day Support (half day)', 'sku' => 'BID-HD', 'category' => 'bid', 'unit_cost' => 80, 'unit_price' => 195, 'stock_qty' => 25, 'unit' => 'session'],
            ['name' => 'Bid-Day Peer Review + Recap Check', 'sku' => 'BID-REV', 'category' => 'bid', 'unit_cost' => 55, 'unit_price' => 135, 'stock_qty' => 40, 'unit' => 'bid'],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                $product + ['is_active' => true]
            );
        }

        $customers = collect([
            ['name' => 'Allison Kent', 'email' => 'allison@example.com', 'phone' => '(404) 555-2201', 'company' => null, 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30303', 'address' => '225 Mitchell St SW'],
            ['name' => 'Derek Cho', 'email' => 'derek@peachtreegc.com', 'phone' => '(470) 555-2210', 'company' => 'Peachtree GC', 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '1200 Cobb Pkwy SE'],
            ['name' => 'Priya Shah', 'email' => 'ops@beltlinebuild.com', 'phone' => '(404) 555-2299', 'company' => 'Beltline Builders', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '410 W Ponce de Leon Ave'],
            ['name' => 'Marcus Lee', 'email' => 'marcus.lee@example.com', 'phone' => '(678) 555-2188', 'company' => null, 'city' => 'Sandy Springs', 'state' => 'GA', 'zip' => '30328', 'address' => '7000 Roswell Rd'],
            ['name' => 'Helen Ortiz', 'email' => 'helen@midtowndev.com', 'phone' => '(404) 555-2177', 'company' => 'Midtown Development', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '1280 West Peachtree St NW'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Mixed-use TI — Level 4', 'service_type' => 'ti', 'status' => 'scheduled', 'sq_ft' => 18400, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Warehouse slab & tilt-up takeoff', 'service_type' => 'takeoff', 'status' => 'in_progress', 'sq_ft' => 42, 'quoted_amount' => 7800],
            ['customer' => 2, 'title' => 'Conceptual budget — multifamily podium', 'service_type' => 'conceptual', 'status' => 'quoted', 'sq_ft' => 28, 'quoted_amount' => 3600],
            ['customer' => 3, 'title' => 'Division 09 bid package — office refresh', 'service_type' => 'csi', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 2100, 'final_amount' => 2350],
            ['customer' => 4, 'title' => 'Bid-day peer review — civic center', 'service_type' => 'bid_day', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 1350, 'final_amount' => 1350],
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
                    'notes' => 'Seeded demo job for Ledgerline ERP. sq_ft stores SF or sheet count depending on service type.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.089, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.089, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.089, 2) : 0,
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
                        'method' => 'ach',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Plan intake — Kent TI'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bid-day review window'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(5)->setTime(7, 0),
                'ends_at' => now()->addDays(5)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => 'Remote / Zoom',
            ]
        );

        $posts = [
            [
                'title' => 'How CSI Division Roll-Ups Keep Sub Quotes Clean',
                'excerpt' => 'Structured takeoffs beat one giant lump sum when you are chasing five trades on a Friday bid.',
                'cover' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1400&q=80',
                'body' => "When every sub prices a different scope slice, your recap sheet turns into forensic accounting. Ledgerline exports division roll-ups that match the bid form you already send — so leveling is about rate, not missing drywall.\n\nSend your template once; we map takeoff lines to your codes on the first job and reuse the mapping on the next.",
            ],
            [
                'title' => 'PDF Takeoff vs BIM: When Each Wins on Atlanta Jobs',
                'excerpt' => 'LOD and revision discipline matter more than the file format on the cover email.',
                'cover' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1400&q=80',
                'body' => "BIM takeoffs shine when the model matches issued-for-construction sheets. PDF measurement still wins on fast TI sets and legacy scans. Ledgerline picks the path based on revision stamps and what your subs will actually trust on bid day.\n\nIf the model is ahead of the drawings, we flag the gap on the cover sheet instead of silently trusting the export.",
            ],
            [
                'title' => 'Conceptual Budgets Owners Can Defend in VE',
                'excerpt' => 'Assembly-level narratives prevent schematic numbers from becoming fiction at DD.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1400&q=80',
                'body' => "Owners want a number before the restroom count is final. Ledgerline documents assumptions — shell, core, typical bay, MEP allowance — so value engineering sessions change assemblies, not mystery math.\n\nShare your target $/SF band and we show where the estimate sits inside it, with explicit risks called out.",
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
            ['category' => 'issues', 'title' => 'Plan revision mid-takeoff', 'body' => "1. Freeze the sheet index you are measuring against.\n2. Log addendum clouds before new quantities.\n3. Reconcile revised areas against prior export.\n4. Note revision on deliverable cover sheet before client pricing."],
            ['category' => 'issues', 'title' => 'Missing spec division cross-reference', 'body' => "Match drawing notes to spec sections before packaging Division 09 or 23. Ledgerline flags orphan spec paragraphs when the takeoff template expects them."],
            ['category' => 'guides', 'title' => 'Takeoff delivery checklist', 'body' => "Day 0: Confirm sheet list, units, and bid form.\nDay 1–2: Measure and structure by CSI.\nDay 3: QA pass + conflict notes.\nDelivery: Excel/PDF export + assumptions page.\nCloseout: Archive in ERP job record."],
            ['category' => 'guides', 'title' => 'How to prep plans for digital takeoff', 'body' => "Flatten PDFs, name sheets consistently, include civil when scope touches site work, and send the latest addendum index. List exclusions up front to avoid rework."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create an estimate job with service type and quote.\n3. Schedule plan intake or bid-day appointments.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and estimating workflow tips.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, products, invoices, scheduling.\nStaff: takeoff jobs and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Estimate over budget vs owner target', 'body' => "Compare assembly $/SF to conceptual assumptions. Check spec upgrades and long-lead items. Run VE worksheet on top three divisions before re-bid."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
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