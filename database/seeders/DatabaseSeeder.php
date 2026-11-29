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
                'phone' => '(614) 555-1055',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oakspanhealth.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-1055',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'campuses@oakspanhealth.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-1055',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakspan Regional Health',
            'company_phone' => '(614) 555-1055',
            'company_email' => 'hello@oakspanhealth.example',
            'whatsapp' => '16145551055',
            'service_area' => 'Columbus, Dublin, Westerville, Grove City & Central Ohio campuses',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Emergency Intake Coord', 'sku' => 'OS-EIC', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Elective Surgery Pathway', 'sku' => 'OS-ESP', 'category' => 'service', 'unit_cost' => 3, 'unit_price' => 12500, 'stock_qty' => 999],
            ['name' => 'Specialty Clinic Visit', 'sku' => 'OS-SCV', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Maternal Care Pathway', 'sku' => 'OS-MCP', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Outpatient Diagnostics Bundle', 'sku' => 'OS-ODB', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 540, 'stock_qty' => 999],
            ['name' => 'Community Referral Intake', 'sku' => 'OS-CRI', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Surgical Kit Pack', 'sku' => 'OS-SKP', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Admission Print Pack', 'sku' => 'OS-APP', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@example.com', 'phone' => '(614) 555-6501', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43205', 'address' => '700 Children\'s Dr'],
            ['name' => 'Dr. Amir Khan', 'email' => 'amir@dublinfp.example', 'phone' => '(614) 555-6510', 'company' => 'Dublin Family Practice', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5005 Emerald Pkwy'],
            ['name' => 'Liaison Desk', 'email' => 'ops@westervillepc.example', 'phone' => '(614) 555-6599', 'company' => 'Westerville Primary Care', 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '300 Polaris Pkwy'],
            ['name' => 'James Cole', 'email' => 'james.cole@example.com', 'phone' => '(614) 555-6588', 'company' => null, 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '3995 Broadway'],
            ['name' => 'Olivia Grant', 'email' => 'olivia@ohioemployer.example', 'phone' => '(614) 555-6577', 'company' => 'Ohio Employer Health', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '41 S High St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Elective pathway — Park', 'service_type' => 'elective', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 12500],
            ['customer' => 1, 'title' => 'Specialty — Dublin FP referral', 'service_type' => 'specialty', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 280],
            ['customer' => 2, 'title' => 'Maternal pathway — Westerville PC', 'service_type' => 'maternal', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 4200],
            ['customer' => 3, 'title' => 'Diagnostics — Cole', 'service_type' => 'diagnostics', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 540, 'final_amount' => 540],
            ['customer' => 4, 'title' => 'Referral desk — Ohio Employer', 'service_type' => 'referral', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 1140, 'final_amount' => 1140],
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
                    'notes' => 'Seeded demo job for Oakspan ERP.',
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
            ['title' => 'Pre-op consult — Park'],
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
            ['title' => 'Referral intake — Ohio Employer'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Bed Status Belongs on One Board',
                'excerpt' => 'Families hate mystery waits after referral.',
                'cover' => 'https://images.unsplash.com/photo-1587351021759-3e8481db3dce?auto=format&fit=crop&w=1200&q=80',
                'body' => "Oakspan stores bed, pathway, and supply flags on the same admission so campus desks answer with facts.",
            ],
            [
                'title' => 'Surgical Kits Without Lost Stock',
                'excerpt' => 'Untracked kits delay OR starts.',
                'cover' => 'https://images.unsplash.com/photo-1516574187841-cb9cc7f409eb?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach kit SKUs to the elective pathway so inventory and slots move together.",
            ],
            [
                'title' => 'Referrals With Real Document Boards',
                'excerpt' => 'A referral without uploads is a dead end.',
                'cover' => 'https://images.unsplash.com/photo-1666214282256-6d7a8ddcf17b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Referral jobs list required docs and destination campus before patients travel.",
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
            ['category' => 'issues', 'title' => 'Patient anxious about elective delay', 'body' => "1. Check OR board.
2. Confirm pre-op clearance.
3. Update pathway.
4. Offer next slot."],
            ['category' => 'issues', 'title' => 'Surgical kit stock shows zero', 'body' => "Check open electives holding kits. Release completed cases. Reconcile after count."],
            ['category' => 'guides', 'title' => 'First elective pathway checklist', 'body' => "1. Referral.
2. Pre-op labs.
3. Medication list.
4. Arrival window."],
            ['category' => 'guides', 'title' => 'From referral to discharge', 'body' => "Referral.
Clearance.
Schedule.
Admission.
Care.
Discharge.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create pathway jobs.
3. Schedule electives.
4. Track surgical kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: pathways, inventory, invoices, scheduling.
Staff: campus-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Bed board shows available but unit full', 'body' => "Refresh census. Close stale holds. Reconcile transfers."],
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
