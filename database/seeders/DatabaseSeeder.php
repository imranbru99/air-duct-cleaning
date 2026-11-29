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
                'phone' => '(704) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearbreezeductworks.com'],
            [
                'name' => 'Lena Ortiz',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@clearbreezeductworks.com'],
            [
                'name' => 'Derek Quinn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'ClearBreeze Ductworks',
            'company_phone' => '(704) 555-0186',
            'company_email' => 'hello@clearbreezeductworks.com',
            'whatsapp' => '17045550186',
            'service_area' => 'Charlotte, NC — Uptown, South End, Ballantyne & nearby',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Residential Duct Clean (system)', 'sku' => 'ADC-RES-1', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 349, 'stock_qty' => 999],
            ['name' => 'Commercial Zone Clean (zone)', 'sku' => 'ADC-COM-1', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 475, 'stock_qty' => 999],
            ['name' => 'Negative Air Machine (day)', 'sku' => 'ADC-NAM-1', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 95, 'stock_qty' => 12],
            ['name' => 'Camera Inspection (run)', 'sku' => 'ADC-CAM-1', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 149, 'stock_qty' => 999],
            ['name' => 'Antimicrobial Fog (system)', 'sku' => 'ADC-FOG-1', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Dryer Vent Add-On', 'sku' => 'ADC-DRY-1', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'Register Wash Kit', 'sku' => 'ADC-REG-1', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'HEPA Filter Cartridge', 'sku' => 'ADC-HEP-1', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 36],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Brooks', 'email' => 'maya@example.com', 'phone' => '(704) 555-4401', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '210 N Church St'],
            ['name' => 'Jonah Hale', 'email' => 'jonah@piedmontprops.com', 'phone' => '(704) 555-4410', 'company' => 'Piedmont Props', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1225 S Church St'],
            ['name' => 'Priya Nair', 'email' => 'ops@queenflats.com', 'phone' => '(704) 555-4499', 'company' => 'Queen Flats PM', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28204', 'address' => '800 E Morehead St'],
            ['name' => 'Chris Vega', 'email' => 'chris.vega@example.com', 'phone' => '(704) 555-4188', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28277', 'address' => '11525 N Community House Rd'],
            ['name' => 'Hannah Cho', 'email' => 'hannah@southendrealty.org', 'phone' => '(704) 555-4177', 'company' => 'South End Realty', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1401 W Morehead St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Whole-home duct clean — Myers Park ranch', 'service_type' => 'residential', 'status' => 'scheduled', 'sq_ft' => 2400, 'quoted_amount' => 485],
            ['customer' => 1, 'title' => 'Office floors 2–3 HVAC ducts', 'service_type' => 'commercial', 'status' => 'in_progress', 'sq_ft' => 18000, 'quoted_amount' => 6200],
            ['customer' => 2, 'title' => 'Corridor returns + sanitizing fog', 'service_type' => 'sanitizing', 'status' => 'quoted', 'sq_ft' => 9500, 'quoted_amount' => 4100],
            ['customer' => 3, 'title' => 'Camera inspection + register detail', 'service_type' => 'camera', 'status' => 'completed', 'sq_ft' => 3100, 'quoted_amount' => 390, 'final_amount' => 375],
            ['customer' => 4, 'title' => 'Listing prep — ducts + dryer add-on', 'service_type' => 'dryer_vent', 'status' => 'invoiced', 'sq_ft' => 2200, 'quoted_amount' => 520, 'final_amount' => 505],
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
                    'notes' => 'Seeded demo duct job for ClearBreeze ERP. sq_ft is conditioned floor area.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.0725, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.0725, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.0725, 2) : 0,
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
            ['title' => 'Residential clean — Brooks home'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'duct_clean',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Camera walkthrough — Piedmont Props'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $images = config('brand.images');
        $posts = [
            [
                'title' => 'Signs Your Charlotte Home Needs Duct Cleaning',
                'excerpt' => 'Dusty registers, uneven rooms, and rising allergy flare-ups often start in the ductwork — not just the filter.',
                'cover' => $images['blog1'],
                'body' => "If supply registers leave a gray ring, rooms never balance, or renovation dust never cleared, your ducts may be circulating debris. ClearBreeze Ductworks starts with a camera look so you see the problem before we quote a whole-home clean.",
            ],
            [
                'title' => 'Why Commercial Buildings Schedule After-Hours Duct Work',
                'excerpt' => 'Offices and clinics keep airflow quiet for tenants by staging negative-air cleans outside peak hours.',
                'cover' => $images['blog2'],
                'body' => "Commercial HVAC duct cleaning needs zone planning, rooftop access, and documentation facilities teams can file. ClearBreeze maps air handlers and distribution runs, then works evenings so daytime occupancy stays uninterrupted.",
            ],
            [
                'title' => 'Camera Inspections Beat Guesswork Estimates',
                'excerpt' => 'Video of trunk lines and key branches turns a verbal pitch into a documented scope.',
                'cover' => $images['blog3'],
                'body' => "Homeowners and property managers deserve proof. We capture before stills, clean with agitation and negative pressure, then revisit the same spots so completion packets match what you paid for.",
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
            ['category' => 'issues', 'title' => 'Rooms still dusty after a filter change', 'body' => "1. Inspect supply boots and returns for debris.\n2. Check trunk lines with a camera if accessible.\n3. Confirm the blower compartment is clean.\n4. Schedule a full duct clean if contamination is confirmed."],
            ['category' => 'issues', 'title' => 'Property manager asks for cleaning documentation', 'body' => "Export before/after photos, zone notes, equipment used, and invoice from the job record. ClearBreeze stores these on the project so PM packets match the work performed."],
            ['category' => 'guides', 'title' => 'Homeowner checklist before the duct crew arrives', 'body' => "Clear furniture away from registers. Secure pets. Note attic or crawl access codes. Replace a dirty filter after the clean, not before. Have gate and parking instructions ready."],
            ['category' => 'guides', 'title' => 'Duct cleaning timeline from inspection to completion', 'body' => "Day 0: Camera inspection and written estimate.\nJob day morning: Seal registers, set negative air.\nMid-job: Agitate trunk and branches, clean returns.\nClose-out: Wipe registers, optional fogging, photo packet."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers.\n2. Create a duct job with sq ft and quote.\n3. Schedule cleans and camera inspections.\n4. Track negative-air machines and supplies.\n5. Invoice and record payments.\n6. Use AI Studio for blog drafts.\n7. Update Settings for phone, WhatsApp, tax."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Equipment stock shows zero but machines are on trucks', 'body' => "Check open jobs still holding rented days. Return gear on completed projects. Adjust stock_qty on Products after physical count."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
