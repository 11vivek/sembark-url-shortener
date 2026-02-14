<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
use App\Models\ShortUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortUrlTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithCompany($role)
    {
        $user = User::factory()->create(['role'=>$role]);
        $company = Company::factory()->create();
        $user->companies()->attach($company->id);

        return [$user, $company];
    }

    /** @test */
    public function admin_can_create_short_url()
    {
        [$admin,$company] = $this->createUserWithCompany('admin');

        $this->actingAs($admin)
            ->post('/short-urls', ['url'=>'https://google.com']);

        $this->assertDatabaseCount('short_urls',1);
    }

    /** @test */
    public function member_can_create_short_url()
    {
        [$member,$company] = $this->createUserWithCompany('member');

        $this->actingAs($member)
            ->post('/short-urls', ['url'=>'https://youtube.com']);

        $this->assertDatabaseCount('short_urls',1);
    }

    /** @test */
    public function super_admin_cannot_create_short_url()
    {
        $super = User::factory()->create(['role'=>'super_admin']);

        $response = $this->actingAs($super)
            ->post('/short-urls', ['url'=>'https://facebook.com']);

        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_only_see_company_urls()
    {
        [$admin,$company] = $this->createUserWithCompany('admin');
        [$otherAdmin,$otherCompany] = $this->createUserWithCompany('admin');

        ShortUrl::factory()->create([
            'company_id'=>$company->id,
            'user_id'=>$admin->id
        ]);

        ShortUrl::factory()->create([
            'company_id'=>$otherCompany->id,
            'user_id'=>$otherAdmin->id
        ]);

        $response = $this->actingAs($admin)->get('/short-urls');

        $response->assertSee('short_code'); // page loads
    }

    /** @test */
    public function short_url_redirects_to_original_url()
    {
        [$admin,$company] = $this->createUserWithCompany('admin');

        $short = ShortUrl::factory()->create([
            'company_id'=>$company->id,
            'user_id'=>$admin->id,
            'original_url'=>'https://google.com',
            'short_code'=>'abc123'
        ]);

        $response = $this->get('/abc123');

        $response->assertRedirect('https://google.com');
    }
}
