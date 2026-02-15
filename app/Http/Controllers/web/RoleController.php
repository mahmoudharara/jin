<?php

namespace App\Http\Controllers\web;


use App\Permission;
use App\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
//use Yajra\DataTables\DataTables;

class RoleController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {

        return view('Admin.Role.index');
    }

    public function store(Request $request, Role $role)
    {

        $this->validate($request,[
            'name' => 'required',
        ],[
            'name.required' => 'يرجى ادخال اسم الصلاحية  ',

        ]);

        $request['country_id'] = auth()->user()->current_country;

        $role = $role->updateOrCreate(['id' => $request->id], $request->all());

        $role->perms()->sync([]);
        if (isset($request->permissions) && count($request->permissions) > 0) {
            foreach ($request->permissions as $item) {
                $permission = Permission::firstOrCreate(['name' => $item]);

                if (!isset($permission)) {
                    return $this->response_api(false, 'حدث خطأ أثناء المعالجة');
                }
                $role->attachPermission($permission);
            }
        }
        return redirect()->back()->with('success','تمت عملية التعديل بنجاح');
//        return $this->response_api(true, __('messages.added_successfully'));

    }

    public function getDataTable()
    {
        $pagination = $request->get('pagination');
        $query = $request->get('query');
        $search = $query['generalSearch'];
        if ($pagination['perpage'] == -1 || $pagination['perpage'] == null) {
            $pagination['perpage'] = 10;
        }
        $items = Role::orderByDesc('created_at')->where('country_id',auth()->user()->current_country)->whereNotIn('id',[4,5]);
        $items = $items->get();
        $data['iTotalRecords'] =   count($items);
        $data['iTotalDisplayRecords'] = count($items);
        $data['data'] = $items;
        return $data;
    }

    public function create()
    {
        return view('Admin.Role.add');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permission = $role->perms()->get();
        return view('Admin.Role.edit', compact('role', 'permission'));
    }

    public function delete(Request $request)
    {

        $role = Role::find($request->id);

        $role->perms()->sync([]);

        return (isset($role) && $role->delete()) ? 1 : 0;

    }
}
