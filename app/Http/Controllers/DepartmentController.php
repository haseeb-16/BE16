<?php
namespace App\Http\Controllers;
use App\Models\Department;
use Illuminate\Http\Request;
class DepartmentController extends Controller {
 public function index(Request $r){$departments=Department::withCount('employees')->search($r->input('search'))->orderBy('name')->paginate(10);return view('lookup.index',['items'=>$departments,'type'=>'departments']);}
 public function create(){return view('lookup.form',['item'=>new Department,'type'=>'departments']);}
 public function store(Request $r){Department::create($r->validate(['name'=>'required|string|max:150|unique:departments,name','description'=>'nullable|string']));return redirect()->route('departments.index')->with('success','Department created.');}
 public function edit(Department $department){return view('lookup.form',['item'=>$department,'type'=>'departments']);}
 public function update(Request $r,Department $department){$department->update($r->validate(['name'=>'required|string|max:150|unique:departments,name,'.$department->id,'description'=>'nullable|string']));return redirect()->route('departments.index')->with('success','Department updated.');}
 public function destroy(Department $department){if($department->employees()->exists())return back()->with('error','Reassign employees before deleting this department.');$department->delete();return back()->with('success','Department deleted.');}
}
