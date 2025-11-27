<?php

namespace App\Post\Testing;

use App\Post\Entities\Post;
use App\Post\UseCases\PostSubmitUseCase;
use App\User\Entities\User;
use App\Website\Entities\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PostSubmitUseCaseTest extends TestCase
{
    use RefreshDatabase;

    protected Website $website;
    protected User $user1;
    protected User $user2;
    protected User $user3;
    protected User $user4;

    protected function setUp(): void
    {
        parent::setUp();

        $this->website = Website::factory()->create(); // error come from this
//        $user1 = User::factory()->create();
//        $user2 = User::factory()->create();
//        $user3 = User::factory()->create();
//        $user4 = User::factory()->create();
//
//        $website->users()->attach([
//            $user2->id,
//            $user3->id
//        ]);
    }

    #[Test]
    public function when_create_post_then_it_returns_post(): void
    {
//        $post = $this->website->posts()->create(
//            Post::factory()->make()->toArray()
//        );
        //Error: Class "App\Website" not found

//        $useCase = new PostSubmitUseCase();
//
//        $created = $useCase->execute($post->toArray());
//
//        $this->assertEquals($this->website->id, $created->website_id);

    }

}
