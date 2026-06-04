<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WikiCategory;
use App\Models\WikiArticle;
use App\Models\WikiRevision;
use Illuminate\Database\Seeder;

class WikiSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $categories = [
            ['name' => 'Getting Started', 'slug' => 'getting-started', 'description' => 'Onboarding and basic guides'],
            ['name' => 'Policies & Procedures', 'slug' => 'policies-procedures', 'description' => 'Company policies and standard procedures'],
            ['name' => 'IT & Tools', 'slug' => 'it-tools', 'description' => 'Technical guides and tool documentation'],
            ['name' => 'HR & Benefits', 'slug' => 'hr-benefits', 'description' => 'HR related guides and benefit information'],
            ['name' => 'Best Practices', 'slug' => 'best-practices', 'description' => 'Development and workflow best practices'],
        ];

        foreach ($categories as $cat) {
            WikiCategory::create($cat);
        }

        $articles = [
            ['title' => 'Employee Onboarding Guide', 'slug' => 'employee-onboarding-guide', 'content' => "# Employee Onboarding Guide\n\nWelcome to the company! This guide will walk you through your first week.\n\n## Day 1\n- Complete HR paperwork\n- Set up your workstation\n- Meet your team\n\n## First Week\n- Complete mandatory training\n- Set up your development environment\n- Schedule 1:1s with your manager\n\n## First Month\n- Learn about our products\n- Understand our development workflow\n- Contribute to your first project", 'category' => 'getting-started'],
            ['title' => 'Remote Work Best Practices', 'slug' => 'remote-work-best-practices', 'content' => "# Remote Work Best Practices\n\n## Communication\n- Use Slack for quick messages\n- Schedule meetings with clear agendas\n- Over-communicate status updates\n\n## Productivity\n- Set up a dedicated workspace\n- Take regular breaks\n- Use the Pomodoro technique\n\n## Tools\n- Ensure VPN is connected\n- Keep your software updated\n- Use the company collaboration tools", 'category' => 'best-practices'],
            ['title' => 'Leave Request Process', 'slug' => 'leave-request-process', 'content' => "# Leave Request Process\n\n## How to Request Leave\n1. Log into the Staff Portal\n2. Navigate to HR Services > Leave Requests\n3. Fill in the dates and reason\n4. Submit for approval\n\n## Approval Workflow\n- Manager reviews the request\n- HR is notified of approvals\n- Calendar is updated automatically\n\n## Types of Leave\n- Annual Leave: 20 days per year\n- Sick Leave: 10 days per year\n- Personal Leave: 5 days per year\n- Maternity/Paternity: As per policy", 'category' => 'hr-benefits'],
            ['title' => 'Setting Up Your Development Environment', 'slug' => 'setup-dev-environment', 'content' => "# Development Environment Setup\n\n## Prerequisites\n- Install Git\n- Install PHP 8.2+\n- Install Composer\n- Install Node.js 20+\n- Install Docker Desktop\n\n## Steps\n1. Clone the repository\n2. Run `composer install`\n3. Copy `.env.example` to `.env`\n4. Run `php artisan key:generate`\n5. Set up your database\n6. Run `npm install && npm run build`\n7. Run `php artisan serve`\n\n## Troubleshooting\nIf you encounter issues, check the troubleshooting section or ask in the #dev-help Slack channel.", 'category' => 'it-tools'],
            ['title' => 'Code Review Guidelines', 'slug' => 'code-review-guidelines', 'content' => "# Code Review Guidelines\n\n## Principles\n- Be respectful and constructive\n- Focus on the code, not the author\n- Explain your reasoning\n\n## What to Look For\n- Code correctness\n- Security implications\n- Performance considerations\n- Test coverage\n- Coding standards\n\n## Process\n1. Create a pull request\n2. Assign reviewers\n3. Address feedback\n4. Merge after approval", 'category' => 'best-practices'],
            ['title' => 'Expense Reimbursement Policy', 'slug' => 'expense-reimbursement', 'content' => "# Expense Reimbursement Policy\n\n## Eligible Expenses\n- Business travel\n- Client entertainment\n- Home office equipment (up to $500)\n- Professional development\n\n## Submission Process\n1. Collect receipts\n2. Fill expense report form\n3. Submit to manager for approval\n4. Finance processes within 15 business days\n\n## Limits\n- No prior approval needed for expenses under $100\n- Expenses over $100 require manager approval\n- Travel over $1,000 requires director approval", 'category' => 'policies-procedures'],
        ];

        foreach ($articles as $art) {
            $category = WikiCategory::where('slug', $art['category'])->first();
            $author = $users->random();

            $article = WikiArticle::create([
                'user_id' => $author->id,
                'title' => $art['title'],
                'slug' => $art['slug'],
                'content' => $art['content'],
                'category_id' => $category->id,
                'is_published' => true,
                'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
                'version' => 1,
            ]);

            WikiRevision::create([
                'wiki_article_id' => $article->id,
                'user_id' => $author->id,
                'content' => $art['content'],
                'version' => 1,
            ]);
        }
    }
}
