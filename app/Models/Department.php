<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Department extends Model {
 use HasFactory;
 protected $fillable=['name','description'];
 public function employees(){return $this->hasMany(Employee::class);}
 public function scopeSearch($q,?string $term){return $q->when($term,fn($q)=>$q->where('name','like',"%{$term}%"));}
}
