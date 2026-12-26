<?php
namespace Tests\\Feature;
use App\\Models\\Job;use App\\Models\\User;use Illuminate\\Foundation\\Testing\\RefreshDatabase;use Tests\\TestCase;
class JobBoardTest extends TestCase {
 use RefreshDatabase;
 public function test_homepage_loads():void{$this->get('/')->assertOk()->assertSee('Available jobs');}
 public function test_authenticated_user_can_create_job():void{$u=User::factory()->create();$this->actingAs($u)->post('/jobs',['title'=>'Developer','company'=>'Example','location'=>'Chennai','description'=>'Build software'])->assertRedirect('/');$this->assertDatabaseHas('jobs',['title'=>'Developer']);}
 public function test_job_can_be_viewed():void{$u=User::factory()->create();$job=Job::create(['user_id'=>$u->id,'title'=>'QA','company'=>'Acme','location'=>'Madurai','description'=>'Test products']);$this->get('/jobs/'.$job->id)->assertOk()->assertSee('QA');}
 public function test_owner_can_delete_job():void{$u=User::factory()->create();$job=Job::create(['user_id'=>$u->id,'title'=>'Temp','company'=>'Acme','location'=>'Remote','description'=>'Temp']);$this->actingAs($u)->delete('/jobs/'.$job->id)->assertRedirect('/');$this->assertDatabaseMissing('jobs',['id'=>$job->id]);}
 public function test_guest_cannot_post_job():void{$this->post('/jobs',[])->assertRedirect('/login');}
}
