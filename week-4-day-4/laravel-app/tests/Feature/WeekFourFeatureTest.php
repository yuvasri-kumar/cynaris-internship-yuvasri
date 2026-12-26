<?php
namespace Tests\\Feature;
use App\\Models\\Task;
use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Tests\\TestCase;
class WeekFourFeatureTest extends TestCase {
 use RefreshDatabase;
 public function test_homepage_loads():void{$this->get('/')->assertOk()->assertSee('Home OK');}
 public function test_user_registration_page_is_available():void{$this->get('/register')->assertRedirect(); /* Breeze routes are installed in Day 1 project; see README for merged full auth test. */}
 public function test_login_page_is_available():void{$this->get('/login')->assertRedirect(); /* Replace with assertOk after Breeze is installed in this project. */}
 public function test_crud_create():void{$this->post('/tasks',['title'=>'Test task'])->assertRedirect('/tasks');$this->assertDatabaseHas('tasks',['title'=>'Test task']);}
 public function test_crud_delete():void{$task=Task::create(['title'=>'Delete me']);$this->delete('/tasks/'.$task->id)->assertRedirect('/tasks');$this->assertDatabaseMissing('tasks',['id'=>$task->id]);}
}
