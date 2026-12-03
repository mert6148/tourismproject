<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            ['name' => 'Amalfi Coast', 'slug' => 'amalfi-coast', 'country' => 'Italy', 'region' => 'Southern Europe', 'excerpt' => 'Pastel villages, lemon groves and the slow rhythm of the Mediterranean.', 'description' => 'Follow the curve of Italy’s most captivating coastline, where colorful villages cling to the cliffs and the sea is never far away. Spend your days wandering old lanes, tasting local flavors and finding a quiet spot to watch the sun go down.', 'image_url' => 'https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?auto=format&fit=crop&w=1400&q=85', 'tag' => 'Coastal escape', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Kyoto', 'slug' => 'kyoto', 'country' => 'Japan', 'region' => 'East Asia', 'excerpt' => 'A quieter kind of magic, tucked between temple gardens and lantern-lit streets.', 'description' => 'Find a softer pace in Kyoto. Walk beneath the vermilion gates of Fushimi Inari, pause in a tucked-away tea house and explore neighborhoods where craft and tradition are part of everyday life.', 'image_url' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1400&q=85', 'tag' => 'Culture & calm', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Marrakech', 'slug' => 'marrakech', 'country' => 'Morocco', 'region' => 'North Africa', 'excerpt' => 'Get wonderfully lost in the colors, courtyards and aromas of the medina.', 'description' => 'Marrakech rewards the curious. Discover hidden riads, lively souks and generous local hospitality, then step beyond the city for a glimpse of the Atlas Mountains.', 'image_url' => 'https://images.unsplash.com/photo-1539020140153-e479b8c22e70?auto=format&fit=crop&w=1400&q=85', 'tag' => 'City of color', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Madeira', 'slug' => 'madeira', 'country' => 'Portugal', 'region' => 'Atlantic Islands', 'excerpt' => 'Dramatic green peaks, ocean air and trails that lead somewhere beautiful.', 'description' => 'Madeira is made for outdoor days and slow evenings. Hike old levada paths through lush forests, take in the island from a clifftop viewpoint and savor fresh seafood by the water.', 'image_url' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=1400&q=85', 'tag' => 'Island nature', 'is_featured' => false, 'sort_order' => 4],
            ['name' => 'Patagonia', 'slug' => 'patagonia', 'country' => 'Argentina & Chile', 'region' => 'South America', 'excerpt' => 'Big skies, wild trails and the kind of silence that stays with you.', 'description' => 'Come for the legendary mountain scenery and stay for the feeling of space. Patagonia brings together glacier viewpoints, welcoming refuges and unforgettable days outside.', 'image_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1400&q=85', 'tag' => 'Wild & remote', 'is_featured' => false, 'sort_order' => 5],
            ['name' => 'Bali', 'slug' => 'bali', 'country' => 'Indonesia', 'region' => 'Southeast Asia', 'excerpt' => 'A little adventure, a little stillness, and a lot of island warmth.', 'description' => 'Balance waterfall swims and rice-field walks with restorative mornings and memorable meals. Bali invites you to make the days your own.', 'image_url' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85', 'tag' => 'Island reset', 'is_featured' => false, 'sort_order' => 6],
        ];

        foreach ($destinations as $destination) {
            Destination::updateOrCreate(['slug' => $destination['slug']], $destination);
        }

        $packages = [
            ['destination' => 'amalfi-coast', 'title' => 'The Amalfi slow road', 'slug' => 'amalfi-slow-road', 'excerpt' => 'A sun-drenched week of coastal walks, family kitchens and sea-view stays.', 'description' => 'Settle into the coastline instead of rushing through it. Share a home-cooked meal, take a boat between villages and wander a stretch of the Path of the Gods with a local guide. Every day leaves room for a long lunch and an unhurried swim.', 'image_url' => 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=1400&q=85', 'duration_days' => 7, 'price' => 1890, 'tag' => 'Small group', 'is_featured' => true, 'sort_order' => 1],
            ['destination' => 'kyoto', 'title' => 'Kyoto, beyond the gates', 'slug' => 'kyoto-beyond-the-gates', 'excerpt' => 'Temple mornings, neighborhood evenings and the craft of a great cup of tea.', 'description' => 'Meet Kyoto at a gentle pace, with early walks through quiet temple grounds, a hands-on craft visit and an evening food stroll led by a local host. Thoughtful stays and time to explore on your own are part of the plan.', 'image_url' => 'https://images.unsplash.com/photo-1478436127897-769e1b3f0f36?auto=format&fit=crop&w=1400&q=85', 'duration_days' => 6, 'price' => 2240, 'tag' => 'Culture trip', 'is_featured' => true, 'sort_order' => 2],
            ['destination' => 'marrakech', 'title' => 'Marrakech & the Atlas', 'slug' => 'marrakech-and-the-atlas', 'excerpt' => 'A medina-to-mountain escape filled with good food and open horizons.', 'description' => 'Start in the medina with a local guide who knows its quieter corners, then head into the foothills of the Atlas for fresh air and village hospitality. This small-group journey pairs rich city days with a restorative mountain stay.', 'image_url' => 'https://images.unsplash.com/photo-1489749798305-4fea3ae63d43?auto=format&fit=crop&w=1400&q=85', 'duration_days' => 8, 'price' => 1560, 'tag' => 'City & nature', 'is_featured' => true, 'sort_order' => 3],
            ['destination' => 'madeira', 'title' => 'Madeira on foot', 'slug' => 'madeira-on-foot', 'excerpt' => 'A restorative island week linking levada paths, mountain air and the coast.', 'description' => 'Follow scenic walking routes through Madeira’s green interior with a local guide, then return to the coast for relaxed evenings and excellent island cooking.', 'image_url' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=1400&q=85', 'duration_days' => 7, 'price' => 1725, 'tag' => 'Active escape', 'is_featured' => false, 'sort_order' => 4],
            ['destination' => 'patagonia', 'title' => 'Patagonia, up close', 'slug' => 'patagonia-up-close', 'excerpt' => 'A once-in-a-lifetime trail journey among the southern Andes.', 'description' => 'Spend your days exploring renowned trails and glacier country with experienced local guides. Comfortable lodge stays and a flexible pace make this wild corner feel welcoming.', 'image_url' => 'https://images.unsplash.com/photo-1464278533981-50106e6176b1?auto=format&fit=crop&w=1400&q=85', 'duration_days' => 10, 'price' => 3480, 'tag' => 'Adventure', 'is_featured' => false, 'sort_order' => 5],
            ['destination' => 'bali', 'title' => 'Bali, your own pace', 'slug' => 'bali-your-own-pace', 'excerpt' => 'Rice terraces, coastal afternoons and space to find your island rhythm.', 'description' => 'Move between a peaceful inland hideaway and a laid-back coastal stay. Enjoy a guided rice-field walk, a waterfall day and plenty of free time to make the island yours.', 'image_url' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85', 'duration_days' => 9, 'price' => 1980, 'tag' => 'Island escape', 'is_featured' => false, 'sort_order' => 6],
        ];

        foreach ($packages as $package) {
            $destination = Destination::where('slug', $package['destination'])->firstOrFail();
            unset($package['destination']);
            TourPackage::updateOrCreate(['slug' => $package['slug']], $package + ['destination_id' => $destination->id]);
        }
    }
}
