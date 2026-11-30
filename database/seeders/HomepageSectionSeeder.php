<?php

namespace Database\Seeders;

use App\Models\HomepageContentItem;
use App\Models\HomepageSection;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            ['slug' => 'hero', 'label' => 'Hero', 'eyebrow' => 'GOREGAON TO GLOBAL - MUMBAI BASED', 'heading' => 'Your business, grown online by a team that works with you.', 'heading_level' => 'h1', 'body' => 'From Goregaon to Global, we are a team of digital professionals who help businesses grow through smart digital marketing and effective website solutions. You work directly with the people doing the work.', 'button_label' => 'Start a conversation', 'button_url' => '#contact', 'secondary_button_label' => 'See what we do', 'secondary_button_url' => '#services', 'sort_order' => 10],
            ['slug' => 'capabilities', 'label' => 'Capabilities ticker', 'heading' => 'INDEPENDENT THINKING. CONNECTED EXECUTION.', 'heading_level' => 'h2', 'body' => null, 'blocks' => ['Digital marketing', 'Performance marketing', 'Website design', 'Website development'], 'sort_order' => 20],
            ['slug' => 'about', 'label' => 'About', 'eyebrow' => 'ABOUT G2G DIGITAL SERVICES', 'heading' => 'A team, not a faceless organisation.', 'heading_level' => 'h2', 'body' => 'G2G Tech Hub is a team of digital professionals offering digital marketing, website design and website development. We bring together creative thinking, technical skill and marketing strategy to help your business strengthen its online presence and reach its growth goals.', 'blocks' => [
                ['heading' => 'Goregaon to Global.', 'body' => 'Our name carries our direction. G2G stands for Goregaon to Global: our roots are in Goregaon, and we believe a business of any size can reach further when its digital presence is built with care. Every project we take on is shaped by that idea.'],
                ['heading' => 'Personal and practical.', 'body' => 'We keep things personal and practical. You talk to the people planning, designing and building your project, we explain our choices in plain language, and we focus on what will actually help your business.'],
            ], 'sort_order' => 30],
            ['slug' => 'services', 'label' => 'Services', 'eyebrow' => 'OUR SERVICES', 'heading' => 'Everything your business needs to be found, trusted and chosen online.', 'heading_level' => 'h2', 'body' => 'Pick one service or bring several together. Our team plans them around your goals so each piece supports the next.', 'button_label' => 'Talk to our team', 'button_url' => '#contact', 'blocks' => [
                ['heading' => 'Digital Marketing', 'body' => 'We help your business reach the right people and turn attention into enquiries.', 'items' => ['Search Engine Optimisation (SEO)', 'Social Media', 'Paid advertising campaigns', 'Content and email marketing', 'Graphic Design', 'Performance tracking and reporting']],
                ['heading' => 'Website Design', 'body' => 'We design websites that look right, read clearly and guide visitors toward getting in touch or buying.', 'items' => ['Layouts planned around your customers', 'Mobile-friendly design', 'Clear structure and messaging', 'Visuals that match your brand', 'Wordpress Website Design']],
                ['heading' => 'Website Development', 'body' => 'We build fast, reliable websites that are easy to manage and ready to grow with your business.', 'items' => ['Business and portfolio websites', 'Online stores', 'Landing pages', 'Custom features and integrations', 'Speed, security and maintenance']],
                ['heading' => 'Creative Solutions', 'body' => 'We support your brand with the creative work that keeps your marketing and website consistent.', 'items' => ['Social media creatives', 'Banners and ad visuals', 'Brand-focused graphics']],
            ], 'sort_order' => 40],
            ['slug' => 'why-us', 'label' => 'Why work with us', 'eyebrow' => 'WHY WORK WITH US', 'heading' => 'Work directly with the people building your growth.', 'heading_level' => 'h2', 'body' => 'Handing your online presence to a large, impersonal organisation can feel like talking to a ticket queue. With our team, you know who is working on your project and you can reach them. Your business is not one account among hundreds. It is the project our team is working on.', 'button_label' => 'Work with our team', 'button_url' => '#contact', 'blocks' => [
                ['heading' => 'A Dedicated Team', 'body' => 'Your project gets the focus of a small group that knows your business, not a rotating cast.'],
                ['heading' => 'Direct Communication', 'body' => 'Ask a question and the person who is doing the work answers it.'],
                ['heading' => 'Strategy and Craft Together', 'body' => 'Marketing thinking and technical skill are in the same team, so your website and your campaigns work toward the same goal.'],
                ['heading' => 'Practical, Honest Advice', 'body' => 'We suggest what fits your goals and budget, and we say so when something is not needed.'],
                ['heading' => 'Plain Language', 'body' => 'We explain what we are doing and why, without jargon.'],
                ['heading' => 'Built to Grow', 'body' => 'We plan your website and marketing so you can add to them as your business develops.'],
            ], 'sort_order' => 50],
            ['slug' => 'process', 'label' => 'Process', 'eyebrow' => 'OUR PROCESS', 'heading' => 'A clear path from first conversation to ongoing growth.', 'heading_level' => 'h2', 'body' => 'We keep every project simple to follow. You always know what is happening, what comes next and what we need from you.', 'button_label' => 'Book a discovery conversation', 'button_url' => '#contact', 'blocks' => [
                ['heading' => 'Discover', 'body' => 'We start by listening. We learn about your business, your customers, your goals and what you already have online.'],
                ['heading' => 'Plan', 'body' => 'We turn what we learned into a clear plan: what we will do, in what order, and how we will know it is working.'],
                ['heading' => 'Design and build', 'body' => 'Our team creates your website, campaigns and creatives, and shares progress with you along the way so you can give feedback early.'],
                ['heading' => 'Launch', 'body' => 'We check the details, go live, and make sure everything works as it should.'],
                ['heading' => 'Optimise', 'body' => 'We review how things are performing, learn from the data, and keep improving your website and marketing.'],
            ], 'sort_order' => 60],
            ['slug' => 'faqs', 'label' => 'FAQs', 'eyebrow' => 'GOOD TO KNOW', 'heading' => 'Questions we hear often.', 'heading_level' => 'h2', 'body' => 'A few helpful answers before we get started.', 'blocks' => [
                ['heading' => 'What does G2G Tech Hub do?', 'body' => 'We are a team of digital professionals offering digital marketing, website design and website development. We also support your brand with creative work such as social media creatives and ad visuals.'],
                ['heading' => 'Who will I be working with?', 'body' => 'You work directly with our team. The people who plan, design and build your project are the people you speak to.'],
                ['heading' => 'Do I need to know about digital marketing or websites before we start?', 'body' => 'No. We explain things in plain language and guide you through each decision.'],
                ['heading' => 'Can I choose just one service?', 'body' => 'Yes. You can start with a website, a marketing campaign or a creative project, and add more when you are ready.'],
                ['heading' => 'How much will it cost, and how long will it take?', 'body' => 'It depends on what your business needs. After we understand your goals, we share a clear plan with the scope, timeline and cost before work begins.'],
                ['heading' => 'Will my website work on phones?', 'body' => 'Yes. We design and build websites to work well on phones, tablets and computers.'],
                ['heading' => 'Will you keep helping after launch?', 'body' => 'Yes. Optimisation is part of how we work, and we can keep supporting your website and marketing as your business grows.'],
                ['heading' => 'How do I get started?', 'body' => 'Send us a short message about your business and what you would like to achieve. We will get back to you to talk through the next steps.'],
            ], 'sort_order' => 70],
            ['slug' => 'blog', 'label' => 'Blog presentation', 'eyebrow' => 'BLOG', 'heading' => 'Latest blog posts.', 'heading_level' => 'h2', 'body' => 'New articles will appear here when available.', 'sort_order' => 80],
            ['slug' => 'contact', 'label' => 'Contact presentation', 'eyebrow' => 'CONTACT G2G TECH HUB', 'heading' => 'Let us talk about your business.', 'heading_level' => 'h2', 'body' => 'Tell us what you are working on and where you want to take it. Our team will get back to you personally.', 'sort_order' => 90],
            ['slug' => 'footer', 'label' => 'Footer', 'heading' => 'G2G Tech Hub', 'heading_level' => 'h2', 'body' => 'G2G Tech Hub. Goregaon to Global. A team of digital professionals helping businesses grow online.', 'sort_order' => 100],
        ];

        $newSections = [];
        foreach ($sections as $section) {
            $record = HomepageSection::query()->firstOrCreate(['slug' => $section['slug']], $section);
            $newSections[$section['slug']] = $record->wasRecentlyCreated;
            $missingValues = [];
            foreach ($section as $key => $value) {
                if ($value !== null && $record->{$key} === null) {
                    $missingValues[$key] = $value;
                }
            }
            if ($missingValues !== []) {
                $record->update($missingValues);
            }
        }

        foreach ([
            'about' => 'about_story',
            'capabilities' => 'capability',
            'services' => 'service',
            'why-us' => 'why_us',
            'process' => 'process_step',
            'faqs' => 'faq',
        ] as $slug => $type) {
            if (! ($newSections[$slug] ?? false)) {
                continue;
            }
            $section = HomepageSection::query()->where('slug', $slug)->firstOrFail();
            foreach ($section->blocks ?? [] as $position => $block) {
                HomepageContentItem::query()->firstOrCreate([
                    'homepage_section_id' => $section->id,
                    'type' => $type,
                    'sort_order' => $position * 10,
                ], [
                    'title' => is_string($block) ? $block : ($block['heading'] ?? ''),
                    'body' => is_array($block) ? ($block['body'] ?? '') : '',
                    'details' => is_array($block) && isset($block['items']) ? ['items' => $block['items']] : null,
                ]);
            }
        }

        $aboutSection = HomepageSection::query()->where('slug', 'about')->firstOrFail();
        if (! $aboutSection->contentItems()->where('type', 'about_pillar')->exists()) {
            foreach ([
                ['title' => 'COLLABORATION', 'body' => 'Marketing, design and development sit together in our team, so your project moves as one piece instead of passing between desks.'],
                ['title' => 'PERSONAL ATTENTION', 'body' => 'Your business gets our focus, and your questions get answered by the people working on your project.'],
                ['title' => 'PRACTICAL SOLUTIONS', 'body' => 'We recommend what fits your goals and your budget, and we keep the work clear and hands-on.'],
            ] as $position => $item) {
                $aboutSection->contentItems()->create([
                    'type' => 'about_pillar',
                    'title' => $item['title'],
                    'body' => $item['body'],
                    'sort_order' => $position * 10,
                ]);
            }
        }

        $primaryMenu = Menu::query()->firstOrCreate(['location' => 'primary'], ['name' => 'Primary navigation']);
        if ($primaryMenu->wasRecentlyCreated) {
            foreach (['Home' => '#home', 'About' => '#about', 'Services' => '#services', 'Why us' => '#why-us', 'Process' => '#process', 'FAQs' => '#faqs', 'Contact' => '#contact'] as $label => $url) {
                MenuItem::query()->create(['menu_id' => $primaryMenu->id, 'label' => $label, 'url' => $url]);
            }
        }

        $footerMenu = Menu::query()->firstOrCreate(['location' => 'footer'], ['name' => 'Footer links']);
        if ($footerMenu->wasRecentlyCreated) {
            foreach (['About' => '#about', 'Services' => '#services', 'Why us' => '#why-us', 'Process' => '#process', 'FAQs' => '#faqs', 'Contact' => '#contact'] as $label => $url) {
                MenuItem::query()->create(['menu_id' => $footerMenu->id, 'label' => $label, 'url' => $url]);
            }
        }
    }
}
