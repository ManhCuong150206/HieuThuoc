<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Post;
use Database\Seeders\HealthArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancerGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_banner_opens_the_published_cancer_guide(): void
    {
        Account::factory()->create(['role' => 'ADMIN']);
        $this->seed(HealthArticleSeeder::class);

        $guide = Post::where('cover_url', Post::CANCER_GUIDE_COVER)->sole();
        $url = route('posts.show', $guide);

        $this->get(route('home'))->assertOk()->assertSeeInOrder([
            '<a class="home-promotion-link" href="'.$url.'">',
            'alt="Hiểu về ung thư từ A–Z"',
        ], false);
        $this->get(route('posts.index'))->assertOk()->assertSee($guide->title);
        $this->get($url)->assertOk()
            ->assertSee($guide->title)
            ->assertSee('href="#tam-soat-ung-thu"', false)
            ->assertSee('id="tam-soat-ung-thu"', false)
            ->assertDontSee('Bác sĩ đầu ngành');

        $guide->update(['status' => 'DRAFT']);
        $this->get(route('home'))->assertOk()->assertDontSee('home-promotion-link');
        $this->get($url)->assertNotFound();
    }
}
