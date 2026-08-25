<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Usern;
class UsernController extends Controller
{
    public function create()
    {
        return view('User.userpage');
    }
    private function validateUser(Request $request, $id = null)
    {
        return Validator::make($request->all(), [
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
           'email' => $id
    ? 'required|email|unique:user_names,email,' . $id
    : 'required|email|unique:user_names,email',
            'phone' => 'required|numeric|digits:11',
            'password' => $id ? 'sometimes|nullable|min:8' : 'required|min:8',
            'hobbies' => 'required|array|min:1',
        ], [
            'first_name.required' => 'required',
            'last_name.required' => 'required',
            'email.required' => 'required',
            'email.email' => 'valid email',
            'email.unique' => 'Email already exists',
            'phone.required' => 'required',
            'phone.digits' => ' 11 digits',
            'password.required' => 'Password is required',
            'password.min' => 'Password at least 8 characters',
            'hobbies.required' => 'Select one hobby',
        ]);
    }
    public function index()
    {
        $users = Usern::latest()->get();
        return response()->json([
            'status' => true,
            'data' => $users,
        ]);
    }
    public function show($id)
    {
        $user = Usern::find($id);
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data' => $user,
        ]);
    }



  public function usersDataTable(Request $request)
    {
        $query = Usern::query();

        $canEdit = auth()->user()->can('edit users');
        $canDelete = auth()->user()->can('delete users');

        return DataTables::eloquent($query)
            ->addColumn('name', function (Usern $user) {
                return $user->first_name . ' ' . $user->last_name;
            })
            ->addColumn('hobbies_list', function (Usern $user) {
                return $user->hobbies
                    ? str_replace(',', ', ', $user->hobbies)
                    : '-';
            })
            ->addColumn('image_html', function (Usern $user) {
                $src = $user->image ? '/storage/' . $user->image : '/images/default.png';
                return '<a href="' . $src . '" target="_blank"><img src="' . $src . '" width="50"></a>';
            })
            // ---> ADD THIS COLUMN DEFINITION <---
            ->addColumn('action', function (Usern $user) use ($canEdit, $canDelete) {
                $btn = '';
                if ($canEdit) {
                    $btn .= '<button class="btn btn-sm btn-warning edit_btn" data-id="' . $user->id . '">Edit</button> ';
                }
                if ($canDelete) {
                    $btn .= '<button class="btn btn-sm btn-danger delete_btn" data-id="' . $user->id . '">Delete</button>';
                }
                return $btn;
            })
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value');
                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('hobbies', 'like', "%{$search}%");
                    });
                }
            }, true)
            ->rawColumns(['image_html', 'action']) // Ensure 'action' is included here
            ->make(true);
    }


    public function store(Request $request)
    {
        Log::info('STORE START');
        Log::info('Request Data:', $request->all());
        $validator = $this->validateUser($request);
        Log::info('Validation completed');
        if ($validator->fails()) {
            Log::error('Validation Failed:', $validator->errors()->toArray());
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        Log::info('Validation Passed');
        try {
            Log::info('Before hobbies implode');
            $hobbies = implode(',', $request->hobbies ?? []);
            Log::info('Hobbies converted:', [
                'hobbies' => $hobbies
            ]);
            Log::info('Before User Create');
            $imagePath = $request->image ?: 'images/default.png';
            Log::info('Image path:', ['image' => $imagePath]);
            $user = Usern::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'hobbies' => $hobbies,
                'image' => $imagePath,
            ]);
            Log::info('User Created Successfully', [
                'user_id' => $user->id
            ]);
            return response()->json([
                'status' => true,
                'message' => 'User saved successfully',
                'data' => $user,
            ]);
        } catch (\Exception $e) {
            Log::error('STORE ERROR:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function uploadImage(Request $request)
    {
        if (!$request->hasFile('image')) {
            return response()->json([
                'message' => 'No image selected'
            ], 400);
        }
        $image = $request->file('image');
        if ($request->id) {

            $imageName = $request->first_name . '_'
                . $request->last_name . '_'
                . $request->email
                . '.'
                . $image->getClientOriginalExtension();
        } else {
            $imageName = $request->first_name . '_'
                . $request->last_name . '_'
                . $request->email
                . '.'
                . $image->getClientOriginalExtension();
        }
        // Store inside storage/app/public/images
        $path = $image->storeAs(
            'images',
            $imageName,
            'public'
        );
        return response()->json([
            'message' => 'Uploaded successfully',
            'path' => $path
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = Usern::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }

        $validator = $this->validateUser($request, $id);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        // keep old image
        $imagePath = $user->image;
        // if new image uploaded from uploadImage()
        if ($request->filled('image')) {

            $imagePath = $request->image;
        }


        $data = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'hobbies' => implode(',', $request->hobbies),
            'image' => $imagePath,
        ];


        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }


        $user->update($data);


        return response()->json([
            'status' => true,
            'message' => 'User updated successfully',
            'image_message' => $imageMessage ?? null,
            'data' => $user,
        ]);
    }
    public function destroy($id)
    {
        $user = Usern::find($id);
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }
        if ($user->image) {

            if (Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

        }
        $user->delete();
        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully',
        ]);
    }
}
