<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProjectDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Schema::hasTable('countries') && DB::table('countries')->count() === 0) {
            foreach (['India', 'United States', 'United Arab Emirates', 'United Kingdom', 'Singapore', 'Canada', 'Australia'] as $name) {
                DB::table('countries')->insert([
                    'name' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if (!Schema::hasTable('projects') || Project::count() > 0) {
            return;
        }

        $copyAsset = function (string $sourceRel, string $targetRel): ?string {
            $src = public_path($sourceRel);
            if (!File::exists($src)) {
                return null;
            }
            Storage::disk('public')->put($targetRel, File::get($src));
            return $targetRel;
        };

        $demos = [
            [
                'project_name' => 'BinaryAI Pro Enterprise Suite',
                'slug' => 'binaryai-pro-enterprise-suite',
                'description' => 'High-volume 1:1 and 2:1 binary compensation engine with automated capping, BV carry-forward, ledger wallets, and real-time rank intelligence.',
                'project_details' => "BinaryAI Pro Enterprise Suite is built for fast-scaling direct selling organizations managing tens of thousands of legs in real time.\n\nKey Architecture Highlights:\n- Automated left/right leg BV matching with configurable daily and weekly payout ceilings.\n- Double-entry e-wallet architecture separation for Holding, Main, Bonus, and TDS Compliance ledgers.\n- Native AI Plan Copilot that answers distributor payout, carry-forward, and rank qualification questions inside the member workspace.\n- Role-based Admin Command Center with instant payout batch auditing, GST/TDS statement export, and KYC approval automation.",
                'category' => 'Binary MLM Software',
                'thumbnail_image' => $copyAsset('frontendassets/images/sections/mlm-command-dashboard.webp', 'projects/thumbnails/demo-binary-pro.webp'),
                'gallery_images' => array_values(array_filter([
                    $copyAsset('frontendassets/images/sections/mlm-genealogy-3d.webp', 'projects/gallery/demo-binary-tree.webp'),
                    $copyAsset('frontendassets/images/sections/mlm-wallet-payouts-3d.webp', 'projects/gallery/demo-binary-wallet.webp'),
                ])),
                'demo_url' => 'https://www.mlmsoftwares.org/',
                'technology_stack' => ['Laravel 12', 'MySQL 8', 'AI Plan Engine', 'Ledger Wallet', 'REST API'],
                'is_featured' => true,
                'status' => Project::STATUS_PUBLISHED,
            ],
            [
                'project_name' => 'MatrixFlow 3x9 Auto-Spillover Platform',
                'slug' => 'matrixflow-3x9-auto-spillover-platform',
                'description' => 'Automated forced matrix placement engine with spillover balancing, board cycle rewards, instant e-pin vouchers, and KYC automation.',
                'project_details' => "MatrixFlow streamlines fixed-width matrix compensation plans (3x3, 3x9, 5x7) with predictable top-to-bottom spillover placement and phase completion bonuses.\n\nPlatform Capabilities:\n- Deterministic breadth-first auto-spillover placement preventing tree deadlocks.\n- Smart Matrix Level Tracker with instant commission split across sponsor, level, and cycle pools.\n- Built-in E-Pin and activation voucher management with GST-ready invoicing.\n- Automated AI Form Filler accelerating onboarding and KYC verification workflows.",
                'category' => 'Matrix MLM Software',
                'thumbnail_image' => $copyAsset('frontendassets/images/sections/mlm-genealogy-3d.webp', 'projects/thumbnails/demo-matrix-flow.webp'),
                'gallery_images' => array_values(array_filter([
                    $copyAsset('frontendassets/images/sections/mlm-command-dashboard.webp', 'projects/gallery/demo-matrix-dash.webp'),
                ])),
                'demo_url' => 'https://www.mlmsoftwares.org/services',
                'technology_stack' => ['PHP 8.3', 'Laravel', 'Auto-Spillover', 'KYC OCR', 'MySQL'],
                'is_featured' => true,
                'status' => Project::STATUS_PUBLISHED,
            ],
            [
                'project_name' => 'PocketMLM iOS & Android Field App',
                'slug' => 'pocketmlm-ios-android-field-app',
                'description' => 'Cross-platform distributor companion app featuring biometric wallet withdrawals, pinch-zoom downline trees, and voice AI assistance.',
                'project_details' => "PocketMLM equips field leaders and distributors with a dedicated native mobile command center for iOS and Android.\n\nIncluded Screens & Workflows:\n- Biometric wallet security with IMPS/UPI/bank withdrawal requests and instant OTP verification.\n- Smooth touch-interactive genealogy explorer supporting deep leg inspection and quick sponsor sharing.\n- Push notification engine for rank upgrades, new member joinings, and weekly payout settlements.\n- Built-in voice AI assistant for bilingual plan explanations and prospect onboarding.",
                'category' => 'MLM Mobile Applications',
                'thumbnail_image' => $copyAsset('frontendassets/images/sections/mlm-mobile-screens-3d.webp', 'projects/thumbnails/demo-mobile-app.webp'),
                'gallery_images' => array_values(array_filter([
                    $copyAsset('frontendassets/images/sections/mlm-wallet-payouts-3d.webp', 'projects/gallery/demo-mobile-wallet.webp'),
                    $copyAsset('frontendassets/images/sections/mlm-ai-automation-hero.webp', 'projects/gallery/demo-mobile-ai.webp'),
                ])),
                'demo_url' => 'https://www.mlmsoftwares.org/mobile-app',
                'technology_stack' => ['Flutter', 'Android', 'iOS', 'FCM Push', 'Voice AI'],
                'is_featured' => false,
                'status' => Project::STATUS_PUBLISHED,
            ],
            [
                'project_name' => 'OmniCart E-Commerce & Repurchase MLM',
                'slug' => 'omnicart-ecommerce-repurchase-mlm',
                'description' => 'Unified multi-vendor catalog, PV/BV repurchase checkout, automated GST tax invoicing, and hybrid unilevel payout engine.',
                'project_details' => "OmniCart bridges D2C product merchandising with network marketing repurchase incentives.\n\nCore Features:\n- Product-level PV/BV point assignment with automatic cart volume attribution.\n- Hybrid Unilevel + Repurchase Override engine calculating instant differential income.\n- Warehouse stock tracking, courier dispatch webhooks, and downloadable GST invoices.\n- Real-time payout settlement ledger for commission holds and return window protection.",
                'category' => 'E-Commerce MLM',
                'thumbnail_image' => $copyAsset('frontendassets/images/sections/mlm-wallet-payouts-3d.webp', 'projects/thumbnails/demo-ecommerce-mlm.webp'),
                'gallery_images' => array_values(array_filter([
                    $copyAsset('frontendassets/images/sections/mlm-command-dashboard.webp', 'projects/gallery/demo-ecommerce-admin.webp'),
                ])),
                'demo_url' => 'https://www.mlmsoftwares.org/ai-integration',
                'technology_stack' => ['Laravel', 'Repurchase Engine', 'Payment Gateway', 'GST Billing', 'Redis'],
                'is_featured' => false,
                'status' => Project::STATUS_PUBLISHED,
            ],
            [
                'project_name' => 'VaultYield Staking & ROI Hybrid (Internal Draft)',
                'slug' => 'vaultyield-staking-roi-hybrid-draft',
                'description' => 'Internal staging preview for Web3 token yield pools and automated multi-tier direct referral distribution.',
                'project_details' => "Internal staging draft — hidden from public /projects showcase until final QA sign-off.",
                'category' => 'Investment MLM',
                'thumbnail_image' => $copyAsset('frontendassets/images/sections/mlm-ai-automation-hero.webp', 'projects/thumbnails/demo-draft-yield.webp'),
                'gallery_images' => [],
                'demo_url' => 'https://www.mlmsoftwares.org/',
                'technology_stack' => ['Web3', 'Solidity', 'Laravel', 'MySQL'],
                'is_featured' => false,
                'status' => Project::STATUS_DRAFT,
            ],
        ];

        foreach ($demos as $demo) {
            if ($demo['thumbnail_image'] !== null) {
                Project::create($demo);
            }
        }
    }
}
