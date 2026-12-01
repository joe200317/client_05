<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPrograms();
        $this->seedBlogPosts();
    }

    private function seedPrograms(): void
    {
        $programs = [
            [
                'category' => 'Mindfulness',
                'type' => 'Program',
                'title' => 'Mindfulness and Conscious Living',
                'description' => "Learn to become more aware of your thoughts, emotions and everyday experiences.\n\nWhat You Will Learn:\n• Understanding your thought patterns\n• Mindful breathing and awareness practices\n• Managing everyday stress\n• Developing conscious responses\n• Improving emotional awareness\n• Living with greater clarity\n\nIdeal For: Individuals, working professionals, homemakers and senior citizens.",
                'schedule_or_format' => 'Ideal for individuals & professionals',
                'button_label' => 'Explore Program',
                'display_order' => 1,
            ],
            [
                'category' => 'Mind and Memory',
                'type' => 'Program',
                'title' => 'Mind and Memory Training',
                'description' => "Develop practical learning habits that support better attention, concentration and memory.\n\nWhat You Will Learn:\n• Improving concentration\n• Practical memory techniques\n• Developing effective learning habits\n• Managing distractions\n• Strengthening observation skills\n• Building confidence in learning\n\nIdeal For: Students, teachers, professionals and lifelong learners.",
                'schedule_or_format' => 'Ideal for students & lifelong learners',
                'button_label' => 'Explore Program',
                'display_order' => 2,
            ],
            [
                'category' => 'Emotional Wellness',
                'type' => 'Program',
                'title' => 'Emotional Balance and Inner Wellness',
                'description' => "Understand your emotional patterns and develop healthier ways of responding to everyday situations.\n\nWhat You Will Learn:\n• Recognising emotional triggers\n• Understanding emotional shifts\n• Managing negative thought patterns\n• Developing self-acceptance\n• Practising compassion and gratitude\n• Improving emotional communication\n\nIdeal For: Individuals experiencing personal challenges or seeking emotional growth.",
                'schedule_or_format' => 'Ideal for personal emotional growth',
                'button_label' => 'Explore Program',
                'display_order' => 3,
            ],
            [
                'category' => 'Life Transformation',
                'type' => 'Program',
                'title' => 'The Secret Code of Life Transformation',
                'description' => "A personal development program inspired by the principles shared in Dr. Anubha Patel's book.\n\nWhat You Will Learn:\n• Discovering your hidden potential\n• Understanding karma and destiny\n• Developing conscious decision-making\n• Changing limiting habit patterns\n• Improving different areas of life\n• Redefining your understanding of success\n\nIdeal For: Individuals seeking personal growth and meaningful life transformation.",
                'schedule_or_format' => 'Inspired by the book',
                'button_label' => 'Explore Program',
                'display_order' => 4,
            ],
            [
                'category' => 'Holistic Wellness',
                'type' => 'Program',
                'title' => 'Holistic Health and Wellness',
                'description' => "Discover everyday practices that support physical, mental and emotional well-being.\n\nWhat You Will Learn:\n• Developing healthy daily rituals\n• Understanding the mind-body connection\n• Practising relaxation techniques\n• Building awareness of personal well-being\n• Developing balanced lifestyle habits\n• Understanding the importance of self-care\n\nIdeal For: Individuals seeking a healthier and more balanced lifestyle.",
                'schedule_or_format' => 'Ideal for balanced living',
                'button_label' => 'Explore Program',
                'display_order' => 5,
            ],
            [
                'category' => 'Wealth Consciousness',
                'type' => 'Program',
                'title' => 'Wealth Consciousness and Financial Mindset',
                'description' => "Understand how your beliefs, habits and decisions influence your relationship with money.\n\nWhat You Will Learn:\n• Recognising limiting beliefs about money\n• Developing financial awareness\n• Understanding value creation\n• Building responsible money habits\n• Developing a growth-oriented mindset\n• Balancing wealth with personal values\n\nIdeal For: Entrepreneurs, professionals and individuals seeking financial awareness.",
                'schedule_or_format' => 'Ideal for entrepreneurs & professionals',
                'button_label' => 'Explore Program',
                'display_order' => 6,
            ],
            [
                'category' => 'Career Growth',
                'type' => 'Program',
                'title' => 'Career and Professional Growth',
                'description' => "Discover your professional strengths and develop a meaningful direction for your career.\n\nWhat You Will Learn:\n• Identifying your abilities and interests\n• Developing professional confidence\n• Improving decision-making skills\n• Building meaningful professional relationships\n• Understanding personal leadership\n• Creating a career growth plan\n\nIdeal For: Students, professionals, entrepreneurs and individuals experiencing career transitions.",
                'schedule_or_format' => 'Ideal for career transitions',
                'button_label' => 'Explore Program',
                'display_order' => 7,
            ],
            [
                'category' => 'Relationship Wellness',
                'type' => 'Program',
                'title' => 'Relationship Wellness and Communication',
                'description' => "Build meaningful relationships through greater awareness, understanding and effective communication.\n\nWhat You Will Learn:\n• Understanding relationship patterns\n• Developing self-respect\n• Improving communication\n• Managing expectations\n• Building trust and compassion\n• Understanding personal boundaries\n\nIdeal For: Individuals, couples, parents and families.",
                'schedule_or_format' => 'Ideal for individuals & families',
                'button_label' => 'Explore Program',
                'display_order' => 8,
            ],
            [
                'category' => 'Spiritual Awareness',
                'type' => 'Consultation',
                'title' => 'Spiritual Awareness and Occult Guidance',
                'description' => "Explore traditional systems of wisdom as tools for personal reflection and self-understanding.\n\nWhat You Will Explore:\n• Understanding personal life patterns\n• Exploring karma and destiny\n• Discovering spiritual awareness\n• Reflecting on personal strengths and challenges\n• Understanding the importance of conscious choices\n• Developing a meaningful approach towards life\n\nIdeal For: Individuals seeking spiritual understanding and personal direction.",
                'schedule_or_format' => 'Consultation-based guidance',
                'button_label' => 'Book a Consultation',
                'display_order' => 9,
            ],
            [
                'category' => 'Corporate Training',
                'type' => 'Corporate Training',
                'title' => 'Corporate Mindfulness and Workplace Wellness',
                'description' => "Help your organisation develop a healthier and more aware working environment.\n\nWhat Your Team Will Learn:\n• Managing workplace stress\n• Improving focus and attention\n• Developing emotional awareness\n• Strengthening team communication\n• Building personal accountability\n• Developing mindful leadership\n\nIdeal For: Companies, educational institutions, leadership teams and organisations.",
                'schedule_or_format' => 'Ideal for organisations & teams',
                'button_label' => 'Enquire for Corporate Training',
                'display_order' => 10,
            ],
        ];

        foreach ($programs as $program) {
            $record = Program::firstOrNew(['title' => $program['title']]);
            $record->fill([
                ...$program,
                'price' => null,
                'button_link' => null,
                'is_visible' => true,
            ]);

            if (! $record->exists) {
                $record->slug = Program::generateUniqueSlug($program['title']);
            }

            $record->save();
        }
    }

    private function seedBlogPosts(): void
    {
        $posts = [
            ['Life Transformation', 'How to Discover the Answers Hidden Within You', 'Begin with awareness and learn to recognise the wisdom already present in your inner world.'],
            ['Karma, Destiny and Spiritual Awareness', 'How Your Present Actions Can Shape Your Future', 'Explore how conscious choices today can influence the direction of your tomorrow.'],
            ['Emotional Wellness', 'Understanding the Root Cause of Emotional Suffering', 'Understand how thought patterns and emotional shifts shape everyday responses.'],
            ['Life Transformation', 'Why You Should Bless Yourself Before Blessing Others', 'Discover why self-care and self-respect create a foundation for supporting others.'],
            ['Karma, Destiny and Spiritual Awareness', 'Understanding the Connection Between Destiny and Free Will', 'Reflect on how destiny and conscious choice work together in personal growth.'],
            ['Life Transformation', 'How to Discover Your Hidden Potential', 'Uncover practical ways to recognise abilities and possibilities within yourself.'],
            ['Career and Personal Development', 'Turning Personal Resolutions Into Meaningful Actions', 'Learn how to move from intention to consistent everyday action.'],
            ['Life Transformation', 'The Importance of Social Awareness and Empowerment', 'Explore how personal growth can contribute to community awareness and empowerment.'],
            ['Emotional Wellness', 'Why Learning to Accept Change Is Important', 'Discover how acceptance can create space for clarity and healthier responses.'],
            ['Mindfulness and Meditation', 'How Neutral Thinking Can Improve Your Decisions', 'Practise clearer decision-making through balanced and aware thinking.'],
            ['Emotional Wellness', 'Understanding Your Emotional Highs and Lows', 'Learn to recognise emotional patterns and respond with greater awareness.'],
            ['Emotional Wellness', 'How Compassion and Gratitude Can Guide Your Life', 'Explore how compassion and gratitude support emotional balance and relationships.'],
            ['Career and Personal Development', 'Five Questions to Ask Before Making Important Decisions', 'Use reflective questions to support more conscious and confident choices.'],
            ['Life Transformation', 'How Your Daily Habits Influence Your Future', 'Understand how small routines shape long-term personal transformation.'],
            ['Life Transformation', 'How to Align Your Inner and Outer World', 'Explore ways to bring your thoughts, values and actions into greater alignment.'],
            ['Health and Holistic Living', 'Seven Daily Rituals for Holistic Wellness', 'Discover simple daily practices that support body, mind and emotional well-being.'],
            ['Wealth and Financial Mindset', 'How to Develop a Healthy Relationship With Money', 'Understand beliefs and habits that shape a responsible approach to wealth.'],
            ['Career and Personal Development', 'Creating a Meaningful Blueprint for Career Growth', 'Identify strengths, interests and directions that support professional growth.'],
            ['Relationships and Communication', 'Five Communication Sutras for Healthy Relationships', 'Learn communication practices that strengthen trust, clarity and compassion.'],
            ['Life Transformation', 'How Self-Realisation Can Redefine Your Success', 'Discover practical lessons inspired by The Secret Code of Life Transformation.'],
        ];

        foreach ($posts as $index => [$category, $title, $excerpt]) {
            $record = BlogPost::firstOrNew(['title' => $title]);
            $record->fill([
                'category' => $category,
                'excerpt' => $excerpt,
                'content' => $excerpt."\n\nThis article explores practical wisdom for conscious living with Dr. Anubha Patel. Full reflections and practices will continue to grow in The Conscious Living Journal.",
                'reading_time' => '4 min read',
                'cover_image_path' => null,
                'published_at' => Carbon::now()->subDays(count($posts) - $index),
                'is_published' => true,
            ]);

            if (! $record->exists) {
                $record->slug = BlogPost::generateUniqueSlug($title);
            }

            $record->save();
        }
    }
}
