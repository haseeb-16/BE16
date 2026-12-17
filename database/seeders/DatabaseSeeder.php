<?php
namespace Database\Seeders;
use App\Models\{Department,Designation,Employee};use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {public function run():void{
$deps=collect(['Human Resources','Engineering','Finance','Marketing'])->map(fn($n)=>Department::firstOrCreate(['name'=>$n]));
$desigs=collect(['HR Officer','Software Engineer','Accountant','Marketing Executive'])->map(fn($n)=>Designation::firstOrCreate(['name'=>$n]));
if(Employee::count()===0){for($i=0;$i<20;$i++){Employee::factory()->create(['department_id'=>$deps[$i%4]->id,'designation_id'=>$desigs[$i%4]->id]);}}
}}
