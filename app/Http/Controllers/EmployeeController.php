<?php
namespace App\Http\Controllers;
use App\Models\{Employee,Department,Designation};
use Illuminate\Http\Request;
class EmployeeController extends Controller {
 private function rules($employee=null): array {$email='required|email|unique:employees,email'.($employee?','.$employee->id:'');return ['first_name'=>'required|string|max:100','last_name'=>'required|string|max:100','email'=>$email,'phone'=>'nullable|string|max:30','department_id'=>'required|exists:departments,id','designation_id'=>'required|exists:designations,id','date_of_birth'=>'nullable|date|before:today','hire_date'=>'required|date','salary'=>'required|numeric|min:0','is_active'=>'required|boolean'];}
 public function index(Request $r){$employees=Employee::with(['department','designation'])->search($r->input('search'))->latest()->paginate(10)->withQueryString();return view('employees.index',compact('employees'));}
 public function create(){return view('employees.form',['employee'=>new Employee,'departments'=>Department::orderBy('name')->get(),'designations'=>Designation::orderBy('name')->get()]);}
 public function store(Request $r){Employee::create($r->validate($this->rules()));return redirect()->route('employees.index')->with('success','Employee created.');}
 public function show(Employee $employee){$employee->load(['department','designation','documents']);return view('employees.show',compact('employee'));}
 public function edit(Employee $employee){return view('employees.form',['employee'=>$employee,'departments'=>Department::orderBy('name')->get(),'designations'=>Designation::orderBy('name')->get()]);}
 public function update(Request $r,Employee $employee){$employee->update($r->validate($this->rules($employee)));return redirect()->route('employees.index')->with('success','Employee updated.');}
 public function destroy(Employee $employee){$employee->delete();return back()->with('success','Employee moved to trash.');}
 public function trashed(){$employees=Employee::onlyTrashed()->with(['department','designation'])->latest('deleted_at')->paginate(10);return view('employees.trashed',compact('employees'));}
 public function restore($id){Employee::onlyTrashed()->findOrFail($id)->restore();return back()->with('success','Employee restored.');}
 public function forceDelete($id){Employee::onlyTrashed()->findOrFail($id)->forceDelete();return back()->with('success','Employee permanently deleted.');}
}
