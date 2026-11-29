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
                'phone' => '(312) 555-0224',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@twistmeadow.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0224',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@twistmeadow.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0224',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Twistmeadow Balloon Studio',
            'company_phone' => '(312) 555-0224',
            'company_email' => 'hello@twistmeadow.example',
            'whatsapp' => '13125550224',
            'service_area' => 'Chicago, Evanston, Oak Park & North Shore',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Helium Tank Deposit', 'sku' => 'BAL-HE-DEP', 'category' => 'gas', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 20],
            ['name' => 'Latex Assortment Bag (100)', 'sku' => 'BAL-LAT-100', 'category' => 'latex', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Chrome Balloon Pack (50)', 'sku' => 'BAL-CHR-50', 'category' => 'specialty', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Arch Frame Kit', 'sku' => 'BAL-FRM-1', 'category' => 'hardware', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 15],
            ['name' => 'Column Base Weight', 'sku' => 'BAL-BASE-1', 'category' => 'hardware', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 40],
            ['name' => 'Electric Inflator (day)', 'sku' => 'BAL-INF-1', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 45, 'stock_qty' => 12],
            ['name' => 'Install Crew Hour', 'sku' => 'SVC-INST-HR', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Color Deck Design', 'sku' => 'SVC-DECK-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@lincolnparkparties.example', 'phone' => '(312) 555-3501', 'company' => 'Lincoln Park Parties', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2100 N Clark St'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@evanstonmuseum.example', 'phone' => '(847) 555-3510', 'company' => 'Evanston Museum Events', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1900 Sheridan Rd'],
            ['name' => 'Hana Kim', 'email' => 'hana@oakparkbrands.example', 'phone' => '(708) 555-3599', 'company' => 'Oak Park Brands', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '100 N Marion St'],
            ['name' => 'Theo Grant', 'email' => 'theo@northshoreweddings.example', 'phone' => '(847) 555-3588', 'company' => 'North Shore Weddings', 'city' => 'Wilmette', 'state' => 'IL', 'zip' => '60091', 'address' => '1200 Central Ave'],
            ['name' => 'Riley Chen', 'email' => 'riley@chicagoactivate.example', 'phone' => '(312) 555-3577', 'company' => 'Chicago Activate', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '400 N Wells St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Birthday arch — Lincoln Park', 'service_type' => 'arch', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 680],
            ['customer' => 1, 'title' => 'Museum garland — Evanston', 'service_type' => 'garland', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 1450],
            ['customer' => 2, 'title' => 'Brand deck + columns — Oak Park', 'service_type' => 'brand', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 2100],
            ['customer' => 3, 'title' => 'Wedding sculpture — North Shore', 'service_type' => 'sculpture', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 920, 'final_amount' => 900],
            ['customer' => 4, 'title' => 'Activation install — Chicago Activate', 'service_type' => 'install', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 1750, 'final_amount' => 1750],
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
                    'notes' => 'Seeded demo job for Twistmeadow ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Inflate — Lincoln Park arch'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Color review — Oak Park Brands'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Build a Wind-Ready Arch',
                'excerpt' => 'Outdoor installs need more than hope.',
                'cover' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Twistmeadow maps span, weights, and forecast before inflate day.",
            ],
            [
                'title' => 'Color Decks That Survive Venue Lighting',
                'excerpt' => 'Approve under real light.',
                'cover' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We photograph decks against venue photos so chrome does not wash out.",
            ],
            [
                'title' => 'Helium Counts Without Mid-Event Panic',
                'excerpt' => 'Tanks are inventory.',
                'cover' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1200&q=80',
                'body' => "Jobs carry tank counts and spare latex for on-site fixes.",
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
            ['category' => 'issues', 'title' => 'Outdoor arch leaning after gusts', 'body' => "1. Add base weights.
2. Shorten sail area.
3. Re-tie frame.
4. Log wind notes."],
            ['category' => 'issues', 'title' => 'Chrome balloons dull under warm lights', 'body' => "Swap to matte accents, adjust deck, photograph under venue lights next time."],
            ['category' => 'guides', 'title' => 'Prep checklist before inflate day', 'body' => "1. Lock color deck.
2. Count tanks and latex.
3. Confirm install window.
4. Pack frame hardware."],
            ['category' => 'guides', 'title' => 'From quote to strike', 'body' => "Quote.
Deposit.
Inflate.
Install.
Strike.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add event clients.
2. Create an install job.
3. Schedule inflate windows.
4. Track helium and latex.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: installs, inventory, invoices, scheduling.
Staff: inflate notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Helium tank inventory shows zero', 'body' => "Return tanks from completed jobs. Adjust after physical count. Check open arches."],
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
