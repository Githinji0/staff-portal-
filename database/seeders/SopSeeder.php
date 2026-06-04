<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sop;
use App\Models\Department;
use Illuminate\Database\Seeder;

class SopSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $departments = Department::all();

        $sops = [
            ['title' => 'Incident Response Procedure', 'content' => "# Incident Response Procedure\n\n## Step 1: Identify\n- Monitor alerts and reports\n- Classify the incident severity\n\n## Step 2: Contain\n- Isolate affected systems\n- Preserve evidence\n\n## Step 3: Eradicate\n- Remove the threat\n- Patch vulnerabilities\n\n## Step 4: Recover\n- Restore systems\n- Verify functionality\n\n## Step 5: Post-Mortem\n- Document lessons learned\n- Update procedures", 'dept' => 'ENG', 'status' => 'published'],
            ['title' => 'New Employee Onboarding SOP', 'content' => "# New Employee Onboarding\n\n## Before Start Date\n- Prepare workstation\n- Set up accounts\n- Assign buddy\n\n## Day 1\n- Office tour\n- IT setup\n- HR orientation\n\n## Week 1\n- Team introductions\n- Training schedule\n- Set goals\n\n## Month 1\n- Performance check-in\n- Feedback collection", 'dept' => 'HR', 'status' => 'published'],
            ['title' => 'Quarterly Budget Planning', 'content' => "# Quarterly Budget Planning\n\n## Timeline\n- 6 weeks before quarter: Initial draft\n- 4 weeks before quarter: Review\n- 2 weeks before quarter: Final approval\n\n## Process\n1. Department heads submit forecasts\n2. Finance reviews and consolidates\n3. Executive team approves\n4. Budgets are allocated", 'dept' => 'FIN', 'status' => 'published'],
            ['title' => 'Customer Complaint Handling', 'content' => "# Customer Complaint Handling\n\n## Acknowledge\n- Respond within 2 hours\n- Empathize with the customer\n\n## Investigate\n- Gather relevant information\n- Identify root cause\n\n## Resolve\n- Provide solution\n- Follow up within 24 hours\n\n## Document\n- Log in CRM\n- Share learnings with team", 'dept' => 'SUPP', 'status' => 'published'],
            ['title' => 'Data Backup and Recovery', 'content' => "# Data Backup and Recovery SOP\n\n## Daily Backups\n- Database: Every 6 hours\n- File storage: Daily incremental\n\n## Weekly Backups\n- Full system backup every Sunday\n- Off-site copy\n\n## Recovery\n- Test quarterly\n- Document RTO and RPO\n- Maintain recovery runbook", 'dept' => 'OPS', 'status' => 'draft'],
        ];

        foreach ($sops as $sop) {
            $dept = Department::where('code', $sop['dept'])->first();

            Sop::create([
                'user_id' => $users->random()->id,
                'title' => $sop['title'],
                'content' => $sop['content'],
                'department_id' => $dept->id,
                'status' => $sop['status'],
                'version' => 1,
                'effective_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                'review_date' => fake()->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            ]);
        }
    }
}
