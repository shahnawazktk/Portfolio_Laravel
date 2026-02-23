<?php

namespace App\Http\Controllers;

use App\Support\SimplePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $skills = $this->getSkills();
        $projects = $this->getProjects();

        return view('home', compact('skills', 'projects'));
    }

    public function projects()
    {
        $projects = $this->getProjects();

        return view('projects', compact('projects'));
    }

    public function projectDetail($id)
    {
        $projects = $this->getProjects();
        $project = collect($projects)->get((int) $id - 1);

        abort_if(!$project, 404);

        return view('project-detail', compact('project', 'id'));
    }

    public function about()
    {
        return view('about');
    }

    public function skills()
    {
        $skills = $this->getSkills();

        return view('skills', compact('skills'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function customizeCv()
    {
        return view('cv-customize');
    }

    public function downloadCv(Request $request)
    {
        $validated = $request->validate([
            'template_key' => 'required|in:laravel,php,fullstack,classic_shah',
            'cv_format' => 'required|in:ats,modern',
            'full_name' => 'required|string|max:120',
            'headline' => 'required|string|max:160',
            'email' => 'nullable|email|max:120',
            'phone' => 'nullable|string|max:60',
            'location' => 'nullable|string|max:120',
            'linkedin' => 'nullable|url|max:255',
            'portfolio' => 'nullable|url|max:255',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg|max:2048',
            'summary' => 'required|string|max:1200',
            'skills' => 'required|string|max:1200',
            'experience' => 'required|string|max:2500',
            'education' => 'nullable|string|max:1200',
            'certifications' => 'nullable|string|max:1200',
            'projects' => 'nullable|string|max:2500',
            'job_description' => 'nullable|string|max:4000',
            'ats_score' => 'nullable|integer|min:0|max:100',
        ]);

        $lines = $this->buildCvLines($validated);
        $title = $validated['cv_format'] === 'modern' ? 'Modern CV' : 'ATS CV';
        $profileImage = $this->extractProfileImage($request);
        $pdf = SimplePdf::fromLines($lines, $title, [
            'profile_image' => $profileImage,
        ]);
        $filename = Str::slug($validated['full_name'] . '-' . $validated['cv_format'] . '-cv') . '.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1200',
            'project_type' => 'nullable|in:new-build,existing-product,maintenance',
            'budget_range' => 'nullable|in:under-2k,2k-5k,5k-10k,10k-plus',
            'timeline' => 'nullable|in:asap,2-4-weeks,1-3-months,flexible',
            'nda_required' => 'nullable|boolean',
        ]);

        // Hook point: store lead/send email/dispatch notification.
        unset($validated);

        $successMessage = 'Thank you for your message! I will get back to you soon.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);
        }

        return back()->with('success', $successMessage);
    }

    private function getSkills(): array
    {
        return [
            [
                'name' => 'Laravel Development',
                'icon' => 'fab fa-laravel',
                'description' => 'Building robust, scalable applications with clean architecture',
                'level' => 95
            ],
            [
                'name' => 'Vue.js / React',
                'icon' => 'fab fa-vuejs',
                'description' => 'Creating interactive, modern frontend interfaces',
                'level' => 85
            ],
            [
                'name' => 'API Development',
                'icon' => 'fas fa-code',
                'description' => 'RESTful APIs, GraphQL, and microservices architecture',
                'level' => 90
            ],
            [
                'name' => 'Database Design',
                'icon' => 'fas fa-database',
                'description' => 'MySQL, PostgreSQL, MongoDB optimization and design',
                'level' => 88
            ],
            [
                'name' => 'DevOps and Deployment',
                'icon' => 'fas fa-server',
                'description' => 'Docker, AWS, CI/CD pipelines and server management',
                'level' => 80
            ],
            [
                'name' => 'UI/UX Design',
                'icon' => 'fas fa-palette',
                'description' => 'Figma, Adobe XD, and responsive design principles',
                'level' => 75
            ]
        ];
    }

    private function getProjects(): array
    {
        return [
            [
                'title' => 'E-Commerce Platform',
                'description' => 'Full-featured online shopping platform with Laravel and Vue.js',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Redis'],
                'category' => 'SaaS',
                'link' => '#'
            ],
            [
                'title' => 'Task Management System',
                'description' => 'Collaborative project management tool with real-time updates',
                'image' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'technologies' => ['Laravel', 'Livewire', 'Tailwind', 'WebSockets'],
                'category' => 'Productivity',
                'link' => '#'
            ],
            [
                'title' => 'Healthcare Portal',
                'description' => 'Patient management system with appointment scheduling',
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'technologies' => ['Laravel', 'React', 'PostgreSQL', 'Stripe'],
                'category' => 'Healthcare',
                'link' => '#'
            ]
        ];
    }

    private function buildCvLines(array $data): array
    {
        if (($data['template_key'] ?? '') === 'classic_shah') {
            return $this->buildClassicShahCvLines($data);
        }

        $isModern = ($data['cv_format'] ?? 'ats') === 'modern';
        $atsInsights = $this->calculateAtsInsights($data);
        $lines = [];
        $lines[] = strtoupper($data['full_name']);
        $lines[] = $data['headline'];

        $contacts = array_filter([
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['location'] ?? null,
            $data['linkedin'] ?? null,
            $data['portfolio'] ?? null,
        ]);

        if ($contacts) {
            $lines[] = '';
            $lines[] = $isModern ? 'CONTACT INFORMATION' : 'CONTACT';
            $lines[] = implode(' | ', $contacts);
        }

        $lines[] = '';
        $lines[] = $isModern ? 'PROFILE SUMMARY' : 'PROFESSIONAL SUMMARY';
        foreach (preg_split('/\r\n|\r|\n/', trim($data['summary'])) as $line) {
            foreach ($this->wrapText($line) as $wrapped) {
                $lines[] = $wrapped;
            }
        }

        $lines[] = '';
        $lines[] = $isModern ? 'KEY SKILLS' : 'CORE SKILLS';
        $skills = array_map('trim', preg_split('/,|\r\n|\r|\n/', $data['skills']));
        $skills = array_values(array_filter($skills));
        if ($skills) {
            foreach (array_chunk($skills, $isModern ? 4 : 6) as $chunk) {
                $lines[] = $isModern
                    ? '- ' . implode('   |   ', $chunk)
                    : implode(' | ', $chunk);
            }
        }

        $lines[] = '';
        $lines[] = 'PROFESSIONAL EXPERIENCE';
        $previousWasContent = false;
        foreach (preg_split('/\r\n|\r|\n/', trim($data['experience'])) as $line) {
            $line = trim($line);
            if ($line === '') {
                if ($previousWasContent) {
                    $lines[] = '';
                }
                $previousWasContent = false;
                continue;
            }

            if (str_contains($line, '||')) {
                $parts = array_map('trim', explode('||', $line));
                if (count($parts) >= 3) {
                    $lines[] = '@@EXP3@@ ' . ($parts[0] ?? '') . ' || ' . ($parts[1] ?? '') . ' || ' . ($parts[2] ?? '');
                } else {
                    foreach ($this->wrapText($line) as $wrapped) {
                        $lines[] = $wrapped;
                    }
                }
            } else {
                foreach ($this->wrapText($line) as $wrapped) {
                    $lines[] = $wrapped;
                }
            }
            $previousWasContent = true;
        }

        if (!empty($data['projects'])) {
            $lines[] = '';
            $lines[] = 'PROJECTS';
            $previousWasContent = false;
            foreach (preg_split('/\r\n|\r|\n/', trim($data['projects'])) as $line) {
                $line = trim($line);
                if ($line === '') {
                    if ($previousWasContent) {
                        $lines[] = '';
                    }
                    $previousWasContent = false;
                    continue;
                }
                if (str_contains($line, '||')) {
                    $parts = array_map('trim', explode('||', $line, 2));
                    $lines[] = '@@PRH@@ ' . ($parts[0] ?? '') . ' || ' . ($parts[1] ?? '');
                } else {
                    foreach ($this->wrapText($line) as $wrapped) {
                        $lines[] = $wrapped;
                    }
                }
                $previousWasContent = true;
            }
        }

        if (!empty($data['education'])) {
            $lines[] = '';
            $lines[] = 'EDUCATION';
            $previousWasContent = false;
            foreach (preg_split('/\r\n|\r|\n/', trim($data['education'])) as $line) {
                $line = trim($line);
                if ($line === '') {
                    if ($previousWasContent) {
                        $lines[] = '';
                    }
                    $previousWasContent = false;
                    continue;
                }

                if (str_contains($line, '||')) {
                    $parts = array_map('trim', explode('||', $line));
                    if (count($parts) >= 4) {
                        $lines[] = '@@EDU4@@ ' . ($parts[0] ?? '') . ' || ' . ($parts[1] ?? '') . ' || ' . ($parts[2] ?? '') . ' || ' . ($parts[3] ?? '');
                    } else {
                        $lines[] = '@@PRH@@ ' . ($parts[0] ?? '') . ' || ' . ($parts[1] ?? '');
                    }
                } else {
                    foreach ($this->wrapText($line) as $wrapped) {
                        $lines[] = $wrapped;
                    }
                }
                $previousWasContent = true;
            }
        }

        if (!empty($data['certifications'])) {
            $lines[] = '';
            $lines[] = 'CERTIFICATIONS';
            $previousWasContent = false;
            foreach (preg_split('/\r\n|\r|\n/', trim($data['certifications'])) as $line) {
                $line = trim($line);
                if ($line === '') {
                    if ($previousWasContent) {
                        $lines[] = '';
                    }
                    $previousWasContent = false;
                    continue;
                }

                if (str_contains($line, '||')) {
                    $parts = array_map('trim', explode('||', $line));
                    if (count($parts) >= 4) {
                        $lines[] = '@@EDU4@@ ' . ($parts[0] ?? '') . ' || ' . ($parts[1] ?? '') . ' || ' . ($parts[2] ?? '') . ' || ' . ($parts[3] ?? '');
                    } else {
                        foreach ($this->wrapText($line) as $wrapped) {
                            $lines[] = $wrapped;
                        }
                    }
                } else {
                    foreach ($this->wrapText($line) as $wrapped) {
                        $lines[] = $wrapped;
                    }
                }
                $previousWasContent = true;
            }
        }

        if (!empty($data['job_description'])) {
            $lines[] = '';
            $lines[] = 'ATS KEYWORD MATCH';
            $lines[] = 'Match Score: ' . $atsInsights['score'] . '%';
            if (!empty($atsInsights['matched'])) {
                $lines[] = 'Matched Keywords: ' . implode(', ', array_slice($atsInsights['matched'], 0, 18));
            }
        }

        return $lines;
    }

    private function calculateAtsInsights(array $data): array
    {
        $job = $data['job_description'] ?? '';
        if (trim($job) === '') {
            return ['score' => 0, 'matched' => []];
        }

        $candidateText = implode(' ', [
            $data['headline'] ?? '',
            $data['summary'] ?? '',
            $data['skills'] ?? '',
            $data['experience'] ?? '',
            $data['projects'] ?? '',
            $data['education'] ?? '',
            $data['certifications'] ?? '',
        ]);

        $jobKeywords = $this->extractKeywords($job);
        $candidateKeywords = $this->extractKeywords($candidateText);

        if (empty($jobKeywords)) {
            return ['score' => 0, 'matched' => []];
        }

        $jobSet = array_values(array_unique($jobKeywords));
        $candidateSet = array_values(array_unique($candidateKeywords));
        $matched = array_values(array_intersect($jobSet, $candidateSet));
        $base = min(40, count($jobSet));
        $score = $base > 0 ? (int) round((count($matched) / $base) * 100) : 0;
        $score = max(0, min(100, $score));

        return [
            'score' => $score,
            'matched' => $matched,
        ];
    }

    private function extractKeywords(string $text): array
    {
        $stopWords = [
            'the', 'and', 'for', 'with', 'that', 'this', 'from', 'into', 'your', 'you', 'are',
            'our', 'will', 'have', 'has', 'had', 'was', 'were', 'but', 'not', 'all', 'any',
            'can', 'able', 'about', 'over', 'under', 'work', 'team', 'role', 'job', 'plus',
            'years', 'year', 'using', 'build', 'built', 'strong', 'good', 'great', 'high',
        ];

        $tokens = preg_split('/[^a-z0-9\+\#\.]+/i', strtolower($text));
        $tokens = array_filter($tokens, static function ($token) use ($stopWords) {
            return strlen($token) >= 3 && !in_array($token, $stopWords, true);
        });

        return array_values($tokens);
    }

    private function buildClassicShahCvLines(array $data): array
    {
        $atsInsights = $this->calculateAtsInsights($data);
        $lines = [];
        $fullName = strtoupper(trim((string) ($data['full_name'] ?? '')));
        $headline = trim((string) ($data['headline'] ?? ''));
        $phone = trim((string) ($data['phone'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $location = trim((string) ($data['location'] ?? ''));
        $summary = trim((string) ($data['summary'] ?? ''));

        $lines[] = '@@JHEAD@@ ' . implode(' || ', [$fullName, $headline, $phone, $email, $location]);
        foreach ($this->wrapText($summary, 84) as $wrapped) {
            $lines[] = '@@JSM@@ ' . $wrapped;
        }

        $skills = array_map('trim', preg_split('/,|\r\n|\r|\n/', (string) ($data['skills'] ?? '')));
        $skills = array_values(array_filter($skills));
        if ($skills) {
            $lines[] = '';
            $lines[] = '@@JSEC@@ Strengths & Skills';
            foreach (array_chunk($skills, 5) as $chunk) {
                $chunk = array_pad($chunk, 5, '');
                $lines[] = '@@JSKROW@@ ' . implode(' || ', $chunk);
            }
        }

        $educationRows = $this->parseDelimitedRows((string) ($data['education'] ?? ''), 4);
        if ($educationRows) {
            $lines[] = '';
            $lines[] = '@@JSEC@@ Academics';
            $lines[] = '@@JT4H@@ Title || Institute || Score || Date';
            foreach ($educationRows as $row) {
                $lines[] = '@@JT4R@@ ' . implode(' || ', $row);
            }
        }

        $experienceRows = $this->parseDelimitedRows((string) ($data['experience'] ?? ''), 3);
        if ($experienceRows) {
            $lines[] = '';
            $lines[] = '@@JSEC@@ Experience';
            $lines[] = '@@JT3H@@ Company || Designation || Duration';
            foreach ($experienceRows as $row) {
                $lines[] = '@@JT3R@@ ' . implode(' || ', $row);
            }

            $lines[] = '';
            $lines[] = '@@JSEC@@ Work History';
            foreach ($experienceRows as $row) {
                $company = $row[0] ?? '';
                $designation = $row[1] ?? '';
                $duration = $row[2] ?? '';
                $lines[] = '@@JBAND@@ ' . $company . ' || ' . $duration;
                foreach ($this->wrapText($designation, 90) as $wrapped) {
                    $lines[] = '@@JTXT@@ ' . $wrapped;
                }
                $lines[] = '';
            }
        }

        $projectBlocks = $this->parseProjectBlocks((string) ($data['projects'] ?? ''));
        if ($projectBlocks) {
            $lines[] = '';
            $lines[] = '@@JSEC@@ Projects';
            foreach ($projectBlocks as $project) {
                $name = $project['name'] ?? '';
                $duration = $project['duration'] ?? '';
                $title = $project['title'] ?? '';
                $description = $project['description'] ?? '';

                $lines[] = '@@JBAND@@ ' . $name . ' || ' . $duration;
                if ($title !== '') {
                    foreach ($this->wrapText($title, 90) as $wrapped) {
                        $lines[] = '@@JTXT@@ ' . $wrapped;
                    }
                }
                if ($description !== '') {
                    foreach ($this->wrapText($description, 90) as $wrapped) {
                        $lines[] = '@@JTXT@@ ' . $wrapped;
                    }
                }
                $lines[] = '';
            }
        }

        if (!empty($data['job_description'])) {
            $lines[] = '';
            $lines[] = '@@JSEC@@ ATS Match';
            $lines[] = '@@JTXT@@ Match Score: ' . $atsInsights['score'] . '%';
            if (!empty($atsInsights['matched'])) {
                $lines[] = '@@JTXT@@ Matched Keywords: ' . implode(', ', array_slice($atsInsights['matched'], 0, 20));
            }
        }

        return $lines;
    }

    private function parseDelimitedRows(string $text, int $expectedParts): array
    {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($text)) as $line) {
            $line = trim($line);
            if ($line === '' || !str_contains($line, '||')) {
                continue;
            }
            $parts = array_map('trim', explode('||', $line));
            if (count($parts) < $expectedParts) {
                $parts = array_pad($parts, $expectedParts, '');
            }
            $rows[] = array_slice($parts, 0, $expectedParts);
        }

        return $rows;
    }

    private function parseProjectBlocks(string $text): array
    {
        $rows = [];
        $blocks = preg_split('/\n\s*\n/', trim((string) $text));
        foreach ($blocks as $block) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $block))));
            if (!$lines) {
                continue;
            }

            $name = $lines[0] ?? '';
            $duration = '';
            if (str_contains($name, '||')) {
                $parts = array_map('trim', explode('||', $name, 2));
                $name = $parts[0] ?? '';
                $duration = $parts[1] ?? '';
            }

            $title = $lines[1] ?? '';
            $description = '';
            if (count($lines) > 2) {
                $description = implode(' ', array_slice($lines, 2));
            }

            $rows[] = [
                'name' => $name,
                'duration' => $duration,
                'title' => $title,
                'description' => $description,
            ];
        }

        return $rows;
    }

    private function wrapText(string $text, int $width = 95): array
    {
        $text = trim(preg_replace('/\s+/', ' ', $text));
        if ($text === '') {
            return [];
        }

        return explode("\n", wordwrap($text, $width, "\n", true));
    }

    private function extractProfileImage(Request $request): ?array
    {
        if (!$request->hasFile('profile_image')) {
            return null;
        }

        $file = $request->file('profile_image');
        if (!$file || !$file->isValid()) {
            return null;
        }

        $bytes = file_get_contents($file->getRealPath());
        if (!$bytes) {
            return null;
        }

        $info = @getimagesizefromstring($bytes);
        if (!$info || ($info['mime'] ?? '') !== 'image/jpeg') {
            return null;
        }

        return [
            'bytes' => $bytes,
            'width' => (int) ($info[0] ?? 0),
            'height' => (int) ($info[1] ?? 0),
        ];
    }
}
