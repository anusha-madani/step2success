<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Internship;

class InternshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
   // 1. Curriculum Development
        Internship::create([
            'title' => 'Curriculum Development Intern',
            'company' => 'Step2Success Org',
            'location' => 'Karachi, Pakistan',
            'type' => 'Remote',
            'category' => 'Education',
            'description' => 'Help us design and structure interactive learning modules for school students.',
            'requirements' => 'Good communication and content writing skills.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 24.8607,
            'longitude' => 67.0011,
        ]);

        // 2. Software Engineer
        Internship::create([
            'title' => 'EdTech Software Engineer Intern',
            'company' => 'CodeSkills Ltd',
            'location' => 'Lahore, Pakistan',
            'type' => 'Full-time',
            'category' => 'Tech',
            'description' => 'Work on scaling our online learning platform using Laravel and Vue.js.',
            'requirements' => 'Basic PHP and Web development knowledge.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 31.5204,
            'longitude' => 74.3587,
        ]);

        // 3. UI/UX Designer
        Internship::create([
            'title' => 'UI/UX Product Design Intern',
            'company' => 'CreativeMind Studio',
            'location' => 'Islamabad, Pakistan',
            'type' => 'Remote',
            'category' => 'Design',
            'description' => 'Create user-friendly wireframes, prototypes, and mobile interfaces for student dashboards.',
            'requirements' => 'Figma proficiency and portfolio of design projects.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 33.6844,
            'longitude' => 73.0479,
        ]);

        // 4. Digital Marketing
        Internship::create([
            'title' => 'Digital Marketing & Growth Intern',
            'company' => 'EduReach Media',
            'location' => 'Karachi, Pakistan',
            'type' => 'Part-time',
            'category' => 'Marketing',
            'description' => 'Manage social media campaigns, SEO content, and student community engagement.',
            'requirements' => 'Experience with Canva, Meta Ads, and social media management.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 24.8934,
            'longitude' => 67.0281,
        ]);

        // 5. Data Analyst
        Internship::create([
            'title' => 'Educational Data Analyst Intern',
            'company' => 'Insight Analytics',
            'location' => 'Peshawar, Pakistan',
            'type' => 'Remote',
            'category' => 'Tech',
            'description' => 'Analyze student course completion rates and generate actionable learning insights.',
            'requirements' => 'Python, SQL, and Excel reporting skills.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 34.0151,
            'longitude' => 71.5249,
        ]);

        // 6. Content Writer
        Internship::create([
            'title' => 'Academic Content Writer',
            'company' => 'Global Scholars Network',
            'location' => 'Rawalpindi, Pakistan',
            'type' => 'Remote',
            'category' => 'Education',
            'description' => 'Write high-quality blogs, study guides, and scholarship information for students.',
            'requirements' => 'Strong English grammar and research capabilities.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 33.5651,
            'longitude' => 73.0169,
        ]);

        // 7. Graphic Designer
        Internship::create([
            'title' => 'Graphic & Visual Arts Intern',
            'company' => 'PixelCraft Education',
            'location' => 'Faisalabad, Pakistan',
            'type' => 'Full-time',
            'category' => 'Design',
            'description' => 'Design course banners, social posts, and educational infographics.',
            'requirements' => 'Adobe Photoshop & Illustrator proficiency.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 31.4504,
            'longitude' => 73.1350,
        ]);

        // 8. AI Research Assistant
        Internship::create([
            'title' => 'AI Learning Assistant Intern',
            'company' => 'NextGen AI Labs',
            'location' => 'Lahore, Pakistan',
            'type' => 'Full-time',
            'category' => 'Tech',
            'description' => 'Assist in fine-tuning AI models for automated student grading and feedback.',
            'requirements' => 'Basic understanding of Python and LLM prompt engineering.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 31.4815,
            'longitude' => 74.3030,
        ]);

        // 9. HR & Student Counselor
        Internship::create([
            'title' => 'HR & Student Relations Intern',
            'company' => 'Step2Success Org',
            'location' => 'Karachi, Pakistan',
            'type' => 'On-site',
            'category' => 'Management',
            'description' => 'Manage student onboarding, mentorship sessions, and internship feedback.',
            'requirements' => 'Strong interpersonal and organization skills.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 24.8297,
            'longitude' => 67.0738,
        ]);

        // 10. Cyber Security Intern
        Internship::create([
            'title' => 'Cyber Security Analyst Intern',
            'company' => 'SecureNet PK',
            'location' => 'Islamabad, Pakistan',
            'type' => 'Remote',
            'category' => 'Tech',
            'description' => 'Monitor platform security, conduct vulnerability scans, and safeguard student data.',
            'requirements' => 'Basic understanding of Web Security & Ethical Hacking fundamentals.',
            'linkedin_link' => 'https://www.linkedin.com/jobs/',
            'latitude' => 33.7294,
            'longitude' => 73.0931,
        ]);
    }
}
