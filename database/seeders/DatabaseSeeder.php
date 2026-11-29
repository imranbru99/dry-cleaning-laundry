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
                'phone' => '(215) 555-0144',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@presslanecleaners.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(215) 555-0144',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'press@presslanecleaners.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(215) 555-0144',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Presslane Cleaners',
            'company_phone' => '(215) 555-0144',
            'company_email' => 'hello@presslanecleaners.example',
            'whatsapp' => '12155550144',
            'service_area' => 'Center City, University City, Fishtown & Greater Philadelphia',
            'tax_rate' => '8.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Dry Clean Suit (2pc)', 'sku' => 'DC-SUIT', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 999],
            ['name' => 'Shirt Laundry (each)', 'sku' => 'LN-SHIRT', 'category' => 'service', 'unit_cost' => 1.5, 'unit_price' => 3.5, 'stock_qty' => 999],
            ['name' => 'Alteration Hem', 'sku' => 'ALT-HEM', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Wedding Gown Clean', 'sku' => 'DC-GOWN', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Leather Jacket Clean', 'sku' => 'DC-LTHR', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Route Pickup Stop', 'sku' => 'RT-STOP', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 8, 'stock_qty' => 999],
            ['name' => 'Garment Bag Pack', 'sku' => 'SUP-BAG', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 6, 'stock_qty' => 200],
            ['name' => 'Solvent Filter Cartridge', 'sku' => 'SUP-FILT', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 24],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena@example.com', 'phone' => '(215) 555-3301', 'company' => null, 'city' => 'Philadelphia', 'state' => 'PA', 'zip' => '19102', 'address' => '1500 Locust St'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@centercitylaw.com', 'phone' => '(215) 555-3310', 'company' => 'Center City Law', 'city' => 'Philadelphia', 'state' => 'PA', 'zip' => '19103', 'address' => '2000 Market St'],
            ['name' => 'Priya Desai', 'email' => 'ops@walnutlofts.com', 'phone' => '(215) 555-3399', 'company' => 'Walnut Lofts HOA', 'city' => 'Philadelphia', 'state' => 'PA', 'zip' => '19107', 'address' => '1100 Walnut St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah.blake@example.com', 'phone' => '(215) 555-3188', 'company' => null, 'city' => 'Philadelphia', 'state' => 'PA', 'zip' => '19147', 'address' => '700 South St'],
            ['name' => 'Ava Chen', 'email' => 'ava@upennfacilities.edu', 'phone' => '(215) 555-3177', 'company' => 'Campus Facilities', 'city' => 'Philadelphia', 'state' => 'PA', 'zip' => '19104', 'address' => '3401 Walnut St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Suit dry clean — Park wardrobe', 'service_type' => 'dry_clean', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 88],
            ['customer' => 1, 'title' => 'Weekly shirts — Center City Law', 'service_type' => 'shirts', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 84],
            ['customer' => 2, 'title' => 'Alterations — HOA event dresses', 'service_type' => 'alterations', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 120],
            ['customer' => 3, 'title' => 'Gown preservation — Blake', 'service_type' => 'gown', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 145, 'final_amount' => 145],
            ['customer' => 4, 'title' => 'Route day — University City', 'service_type' => 'route', 'status' => 'invoiced', 'sq_ft' => 18, 'quoted_amount' => 144, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Presslane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2) : 0,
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
            ['title' => 'Pickup — Elena Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Route — University City'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'route',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Tag Stains Before Drop-Off',
                'excerpt' => 'A 30-second note saves a re-clean cycle.',
                'cover' => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=1200&q=80',
                'body' => "Presslane asks for stain age and source on intake so pressers choose the right approach the first time.",
            ],
            [
                'title' => 'Why Shirt Cadence Beats Sunday Panic',
                'excerpt' => 'Weekly tickets keep closets predictable.',
                'cover' => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Office clients who set a Friday pickup rarely scramble for Monday meetings.",
            ],
            [
                'title' => 'What Rush Lane Really Means',
                'excerpt' => 'Same-day turns need early tickets and clear care tags.',
                'cover' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish cut-off times so rush expectations match the press schedule.",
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
            ['category' => 'issues', 'title' => 'Suit came back with a lingering odor', 'body' => "1. Check intake notes for smoke or perfume flags.
2. Re-open the ticket for odor neutralization.
3. Confirm hang time before pickup.
4. Log the rework on the job."],
            ['category' => 'issues', 'title' => 'Missing hanger on a multi-piece ticket', 'body' => "Scan the ticket barcode, check the ready rack photo, and alert the route driver before the stop."],
            ['category' => 'guides', 'title' => 'Prep a garment bag for route pickup', 'body' => "1. Empty pockets.
2. Pin stain notes.
3. Separate leather.
4. Zip the bag before the stop window."],
            ['category' => 'guides', 'title' => 'From drop-off to ready alert', 'body' => "Intake.
Ticket.
Process.
Press.
Ready SMS.
Pickup or route."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a ticket/job.
3. Schedule pickups.
4. Track bags and filters.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, routes.
Staff: intake and press updates."],
            ['category' => 'troubleshoot', 'title' => 'Route stop shows ready but bag is missing', 'body' => "Confirm rack location on the ticket, recount the ready rail, and delay the stop if needed."],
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
