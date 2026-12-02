<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Office;
use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Reason;
use App\Models\Sector;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Stat;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $site = config('site');

        foreach (SiteSettings::defaults() as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach ($site['services'] as $index => $service) {
            Service::firstOrCreate(
                ['slug' => Str::slug($service['title'])],
                [
                    'title' => $service['title'],
                    'icon' => $service['icon'],
                    'summary' => $service['summary'],
                    'description' => $service['description'] ?? null,
                    'features' => $service['features'],
                    'image' => $service['image'] ?? null,
                    'is_featured' => $index === 0,
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach ($site['gallery'] as $index => $project) {
            Project::firstOrCreate(
                ['slug' => Str::slug($project['title'])],
                [
                    'title' => $project['title'],
                    'category' => $project['category'],
                    'caption' => $project['caption'],
                    'alt' => $project['alt'],
                    'image' => $project['image'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach ($site['faqs'] as $index => $faq) {
            Faq::firstOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach ($site['offices'] as $index => $office) {
            Office::firstOrCreate(
                ['city' => $office['city']],
                [
                    'label' => $office['label'],
                    'address' => $office['address'],
                    'phone' => $office['phone'],
                    'phone_display' => $office['phone_display'],
                    'map_url' => $office['map'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach ($site['stats'] as $index => $stat) {
            Stat::firstOrCreate(
                ['label' => $stat['label']],
                [
                    'value' => $stat['value'],
                    'detail' => $stat['detail'],
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach ($site['process'] as $index => $step) {
            ProcessStep::firstOrCreate(
                ['title' => $step['title']],
                [
                    'description' => $step['text'],
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach ($site['reasons'] as $index => $reason) {
            Reason::firstOrCreate(
                ['title' => $reason['title']],
                [
                    'text' => $reason['text'],
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach ($site['sectors'] as $index => $sector) {
            Sector::firstOrCreate(
                ['name' => $sector],
                ['sort_order' => $index + 1],
            );
        }
    }
}
