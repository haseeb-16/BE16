<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
class Employee extends Model {
 use HasFactory, SoftDeletes;
 protected $fillable=['first_name','last_name','email','phone','department_id','designation_id','date_of_birth','hire_date','salary','is_active'];
 protected function casts(): array {return ['date_of_birth'=>'date','hire_date'=>'date','salary'=>'decimal:2','is_active'=>'boolean','deleted_at'=>'datetime'];}
 public function department(){return $this->belongsTo(Department::class);}
 public function designation(){return $this->belongsTo(Designation::class);}
 public function documents(){return $this->hasMany(EmployeeDocument::class);}
 public function getFullNameAttribute(): string{return trim($this->first_name.' '.$this->last_name);}
 public function scopeSearch(Builder $q,?string $term): Builder {return $q->when($term,function($q)use($term){$q->where(fn($w)=>$w->where('first_name','like',"%$term%")->orWhere('last_name','like',"%$term%")->orWhere('email','like',"%$term%")->orWhere('phone','like',"%$term%"));});}
 public function scopeActive(Builder $q): Builder{return $q->where('is_active',true);}
}
