<?php

namespace App\Repositories;

class BlogRepository
{
    public static function all(): array
    {
        return [
            1 => [
                'id' => 1,
                'title' => 'Building Scalable Web Applications with Modern Microservices Architecture',
                'slug' => 'building-scalable-web-applications-microservices',
                'category' => 'Web Development',
                'category_slug' => 'web-development',
                'author' => 'INFYNOSPARK Engineering Team',
                'author_role' => 'Principal Software Architect',
                'date' => 'May 15, 2024',
                'read_time' => '6 min read',
                'featured_image' => 'assets/images/blog/blog-1.jpg',
                'excerpt' => 'Discover how microservices architecture decouples enterprise web monoliths into high-concurrency, independently deployable web services.',
                'content' => 'Microservices architecture has revolutionized how modern enterprise web applications are designed, deployed, and scaled. Rather than building a single monolithic codebase, microservices decompose software platforms into autonomous, lightweight services that communicate over resilient RESTful APIs or asynchronous event buses.',
            ],
            2 => [
                'id' => 2,
                'title' => 'BioInfyno: Revolutionizing Enterprise Access Control via Self-Claiming Biometrics',
                'slug' => 'bioinfyno-revolutionizing-access-control-biometrics',
                'category' => 'Biometric Tech',
                'category_slug' => 'biometric-tech',
                'author' => 'INFYNOSPARK Hardware Labs',
                'author_role' => 'Lead Hardware & Security Engineer',
                'date' => 'June 02, 2024',
                'read_time' => '8 min read',
                'featured_image' => 'assets/images/bioinfyno-device.png',
                'excerpt' => 'An in-depth look into BioInfyno — the world’s first self-claiming biometric hardware kiosk and real-time ERP ecosystem.',
                'content' => 'Legacy attendance systems and card swipe turnstiles suffer from buddy punching, physical card loss, and tedious administrative registration queues. BioInfyno replaces outdated access hardware with a self-claiming biometric ecosystem powered by sub-200ms 3D liveness detection and automated QR code onboarding.',
            ],
            3 => [
                'id' => 3,
                'title' => 'Predictive Data Analytics: How Machine Learning Transforms Raw Enterprise Data',
                'slug' => 'predictive-data-analytics-machine-learning-enterprise',
                'category' => 'Data Science & AI',
                'category_slug' => 'data-ai',
                'author' => 'Data Intelligence Group',
                'author_role' => 'Head of Data Science',
                'date' => 'July 10, 2024',
                'read_time' => '5 min read',
                'featured_image' => 'assets/images/blog/blog-3.jpg',
                'excerpt' => 'Learn how predictive machine learning models extract actionable business intelligence from complex corporate data streams.',
                'content' => 'In today’s data-rich business landscape, enterprise leaders must move beyond reactive reporting. Predictive analytics leverages statistical algorithms and machine learning models to forecast market demand, detect anomalies in real-time, and optimize resource allocation.',
            ],
        ];
    }

    public static function find(int $id): ?array
    {
        return static::all()[$id] ?? null;
    }
}
