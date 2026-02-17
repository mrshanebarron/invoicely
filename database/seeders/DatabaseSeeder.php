<?php

namespace Database\Seeders;

use App\Models\BusinessProfile;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Sarah Mitchell',
            'email' => 'admin@invoicely.com',
            'password' => bcrypt('password'),
        ]);

        BusinessProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Mitchell Design Studio',
            'business_email' => 'hello@mitchelldesign.co',
            'business_phone' => '(415) 555-0192',
            'address' => '742 Valencia Street, Suite 200',
            'city' => 'San Francisco',
            'state' => 'CA',
            'zip' => '94110',
            'country' => 'US',
            'tax_id' => '87-1234567',
            'currency' => 'USD',
            'default_notes' => 'Thank you for your business! Payment is appreciated within the due date.',
            'default_terms' => 'Net 30. Late payments subject to 1.5% monthly interest.',
        ]);

        // Clients
        $clients = [];

        $clients[] = Client::create([
            'user_id' => $user->id,
            'name' => 'James Thornton',
            'company' => 'Thornton & Associates',
            'email' => 'james@thornton-law.com',
            'phone' => '(415) 555-0234',
            'address' => '100 Pine Street',
            'city' => 'San Francisco',
            'state' => 'CA',
            'zip' => '94111',
            'total_billed' => 8500,
            'total_paid' => 5500,
        ]);

        $clients[] = Client::create([
            'user_id' => $user->id,
            'name' => 'Elena Rodriguez',
            'company' => 'Bloom Botanicals',
            'email' => 'elena@bloombotanicals.com',
            'phone' => '(510) 555-0178',
            'address' => '2847 College Ave',
            'city' => 'Berkeley',
            'state' => 'CA',
            'zip' => '94705',
            'total_billed' => 4200,
            'total_paid' => 4200,
        ]);

        $clients[] = Client::create([
            'user_id' => $user->id,
            'name' => 'Marcus Chen',
            'company' => 'Pixel Perfect Labs',
            'email' => 'marcus@pixelperfect.io',
            'phone' => '(650) 555-0311',
            'address' => '800 El Camino Real',
            'city' => 'Menlo Park',
            'state' => 'CA',
            'zip' => '94025',
            'total_billed' => 12750,
            'total_paid' => 9250,
        ]);

        $clients[] = Client::create([
            'user_id' => $user->id,
            'name' => 'Amara Wilson',
            'company' => 'Sunrise Cafe',
            'email' => 'amara@sunrisecafe.co',
            'phone' => '(415) 555-0456',
            'address' => '1200 Irving St',
            'city' => 'San Francisco',
            'state' => 'CA',
            'zip' => '94122',
            'total_billed' => 1800,
            'total_paid' => 1800,
        ]);

        $clients[] = Client::create([
            'user_id' => $user->id,
            'name' => 'David Park',
            'company' => 'NovaTech Solutions',
            'email' => 'david@novatech.dev',
            'phone' => '(408) 555-0289',
            'address' => '2000 N First St',
            'city' => 'San Jose',
            'state' => 'CA',
            'zip' => '95131',
            'total_billed' => 6400,
            'total_paid' => 3200,
        ]);

        // Invoices

        // 1. Paid invoice — Thornton
        $inv1 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[0]->id,
            'invoice_number' => 'INV-2026-0001',
            'status' => 'paid',
            'issue_date' => '2026-01-10',
            'due_date' => '2026-02-09',
            'subtotal' => 5500,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => 5500,
            'amount_paid' => 5500,
            'notes' => 'Website redesign — phase 1 complete.',
            'terms' => 'Net 30',
            'share_token' => Str::random(48),
            'sent_at' => '2026-01-10 10:00:00',
            'viewed_at' => '2026-01-10 14:30:00',
            'paid_at' => '2026-01-25 09:15:00',
        ]);
        InvoiceItem::create(['invoice_id' => $inv1->id, 'description' => 'Website Design — Homepage & Inner Pages (5 pages)', 'quantity' => 1, 'unit_price' => 3500, 'amount' => 3500, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv1->id, 'description' => 'Responsive Development & Testing', 'quantity' => 1, 'unit_price' => 1500, 'amount' => 1500, 'sort_order' => 1]);
        InvoiceItem::create(['invoice_id' => $inv1->id, 'description' => 'Content Migration & SEO Setup', 'quantity' => 1, 'unit_price' => 500, 'amount' => 500, 'sort_order' => 2]);
        Payment::create(['invoice_id' => $inv1->id, 'amount' => 5500, 'method' => 'bank_transfer', 'reference' => 'ACH-20260125', 'payment_date' => '2026-01-25']);

        // 2. Sent invoice — Thornton (phase 2)
        $inv2 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[0]->id,
            'invoice_number' => 'INV-2026-0005',
            'status' => 'sent',
            'issue_date' => '2026-02-10',
            'due_date' => '2026-03-12',
            'subtotal' => 3000,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => 3000,
            'amount_paid' => 0,
            'notes' => 'Phase 2 — Blog integration & contact forms.',
            'terms' => 'Net 30',
            'share_token' => Str::random(48),
            'sent_at' => '2026-02-10 09:00:00',
        ]);
        InvoiceItem::create(['invoice_id' => $inv2->id, 'description' => 'Blog Design & Development', 'quantity' => 1, 'unit_price' => 1800, 'amount' => 1800, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv2->id, 'description' => 'Contact Forms & CRM Integration', 'quantity' => 1, 'unit_price' => 1200, 'amount' => 1200, 'sort_order' => 1]);

        // 3. Paid invoice — Bloom Botanicals
        $inv3 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[1]->id,
            'invoice_number' => 'INV-2026-0002',
            'status' => 'paid',
            'issue_date' => '2026-01-15',
            'due_date' => '2026-02-14',
            'subtotal' => 4200,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => 4200,
            'amount_paid' => 4200,
            'notes' => 'Brand identity package — complete.',
            'terms' => 'Net 30',
            'share_token' => Str::random(48),
            'sent_at' => '2026-01-15 11:00:00',
            'viewed_at' => '2026-01-15 16:00:00',
            'paid_at' => '2026-02-01 10:00:00',
        ]);
        InvoiceItem::create(['invoice_id' => $inv3->id, 'description' => 'Logo Design (3 concepts + revisions)', 'quantity' => 1, 'unit_price' => 1800, 'amount' => 1800, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv3->id, 'description' => 'Brand Guidelines Document', 'quantity' => 1, 'unit_price' => 900, 'amount' => 900, 'sort_order' => 1]);
        InvoiceItem::create(['invoice_id' => $inv3->id, 'description' => 'Business Card & Stationery Design', 'quantity' => 1, 'unit_price' => 750, 'amount' => 750, 'sort_order' => 2]);
        InvoiceItem::create(['invoice_id' => $inv3->id, 'description' => 'Social Media Templates (10)', 'quantity' => 10, 'unit_price' => 75, 'amount' => 750, 'sort_order' => 3]);
        Payment::create(['invoice_id' => $inv3->id, 'amount' => 4200, 'method' => 'credit_card', 'reference' => 'STRIPE-4829', 'payment_date' => '2026-02-01']);

        // 4. Overdue invoice — Pixel Perfect
        $inv4 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[2]->id,
            'invoice_number' => 'INV-2026-0003',
            'status' => 'overdue',
            'issue_date' => '2026-01-05',
            'due_date' => '2026-02-04',
            'subtotal' => 3500,
            'tax_rate' => 8.625,
            'tax_amount' => 301.88,
            'discount_amount' => 0,
            'total' => 3801.88,
            'amount_paid' => 0,
            'notes' => 'Monthly retainer — January 2026.',
            'terms' => 'Net 30. Late fee: 1.5%/month.',
            'share_token' => Str::random(48),
            'sent_at' => '2026-01-05 08:30:00',
            'viewed_at' => '2026-01-06 11:00:00',
        ]);
        InvoiceItem::create(['invoice_id' => $inv4->id, 'description' => 'UI/UX Design Retainer (40 hrs)', 'quantity' => 40, 'unit_price' => 75, 'amount' => 3000, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv4->id, 'description' => 'Design System Maintenance', 'quantity' => 1, 'unit_price' => 500, 'amount' => 500, 'sort_order' => 1]);

        // 5. Paid — Pixel Perfect (older)
        $inv5 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[2]->id,
            'invoice_number' => 'INV-2025-0012',
            'status' => 'paid',
            'issue_date' => '2025-12-01',
            'due_date' => '2025-12-31',
            'subtotal' => 5450,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'discount_amount' => 200,
            'total' => 5250,
            'amount_paid' => 5250,
            'notes' => 'App design project — milestone 2.',
            'terms' => 'Net 30',
            'share_token' => Str::random(48),
            'sent_at' => '2025-12-01 09:00:00',
            'paid_at' => '2025-12-20 14:00:00',
        ]);
        InvoiceItem::create(['invoice_id' => $inv5->id, 'description' => 'Mobile App UI Design (12 screens)', 'quantity' => 12, 'unit_price' => 350, 'amount' => 4200, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv5->id, 'description' => 'Interactive Prototype (Figma)', 'quantity' => 1, 'unit_price' => 1250, 'amount' => 1250, 'sort_order' => 1]);
        Payment::create(['invoice_id' => $inv5->id, 'amount' => 5250, 'method' => 'bank_transfer', 'reference' => 'WIRE-1220', 'payment_date' => '2025-12-20']);

        // 6. Paid — Sunrise Cafe
        $inv6 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[3]->id,
            'invoice_number' => 'INV-2026-0004',
            'status' => 'paid',
            'issue_date' => '2026-01-20',
            'due_date' => '2026-02-19',
            'subtotal' => 1800,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => 1800,
            'amount_paid' => 1800,
            'notes' => 'Menu redesign and social media graphics.',
            'terms' => 'Due on receipt',
            'share_token' => Str::random(48),
            'sent_at' => '2026-01-20 12:00:00',
            'paid_at' => '2026-01-22 08:45:00',
        ]);
        InvoiceItem::create(['invoice_id' => $inv6->id, 'description' => 'Menu Layout Design (Print + Digital)', 'quantity' => 1, 'unit_price' => 1200, 'amount' => 1200, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv6->id, 'description' => 'Instagram Story Templates (6)', 'quantity' => 6, 'unit_price' => 100, 'amount' => 600, 'sort_order' => 1]);
        Payment::create(['invoice_id' => $inv6->id, 'amount' => 1800, 'method' => 'paypal', 'reference' => 'PP-8834', 'payment_date' => '2026-01-22']);

        // 7. Draft — NovaTech
        $inv7 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[4]->id,
            'invoice_number' => 'INV-2026-0006',
            'status' => 'draft',
            'issue_date' => '2026-02-17',
            'due_date' => '2026-03-19',
            'subtotal' => 6400,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => 6400,
            'amount_paid' => 0,
            'notes' => 'SaaS dashboard redesign — full project.',
            'terms' => 'Net 30',
            'share_token' => Str::random(48),
        ]);
        InvoiceItem::create(['invoice_id' => $inv7->id, 'description' => 'Dashboard UI Redesign (8 views)', 'quantity' => 8, 'unit_price' => 500, 'amount' => 4000, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv7->id, 'description' => 'Component Library (Tailwind)', 'quantity' => 1, 'unit_price' => 1600, 'amount' => 1600, 'sort_order' => 1]);
        InvoiceItem::create(['invoice_id' => $inv7->id, 'description' => 'Data Visualization Charts (4)', 'quantity' => 4, 'unit_price' => 200, 'amount' => 800, 'sort_order' => 2]);

        // 8. Viewed — NovaTech (partial pay)
        $inv8 = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $clients[4]->id,
            'invoice_number' => 'INV-2026-0007',
            'status' => 'viewed',
            'issue_date' => '2026-02-01',
            'due_date' => '2026-03-03',
            'subtotal' => 3200,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => 3200,
            'amount_paid' => 1600,
            'notes' => 'Consulting & strategy sessions.',
            'terms' => 'Net 30',
            'share_token' => Str::random(48),
            'sent_at' => '2026-02-01 10:00:00',
            'viewed_at' => '2026-02-02 15:30:00',
        ]);
        InvoiceItem::create(['invoice_id' => $inv8->id, 'description' => 'Product Strategy Workshop (2 days)', 'quantity' => 2, 'unit_price' => 1200, 'amount' => 2400, 'sort_order' => 0]);
        InvoiceItem::create(['invoice_id' => $inv8->id, 'description' => 'User Research & Personas Report', 'quantity' => 1, 'unit_price' => 800, 'amount' => 800, 'sort_order' => 1]);
        Payment::create(['invoice_id' => $inv8->id, 'amount' => 1600, 'method' => 'bank_transfer', 'reference' => 'ACH-20260210', 'payment_date' => '2026-02-10']);
    }
}
