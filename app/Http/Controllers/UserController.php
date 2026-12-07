<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\LevelModel;
use App\Models\UserModel;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $levels = LevelModel::all();
        return view('user.index', compact('levels'));
    }

    public function list(Request $request)
    {
        $users = UserModel::select('user_id', 'username', 'nama', 'level_id')
            ->with('level')
            ->when($request->level_id, fn ($query, $levelId) => $query->where('level_id', $levelId));

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('aksi', fn ($user) => view('user.partials.aksi', ['user' => $user])->render())
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function create()
    {
        $levels = LevelModel::all();
        return view('user.create', compact('levels'));
    }

    public function store(UserRequest $request)
    {
        UserModel::create($request->validated());
        return redirect()->route('user.index')->with('success', 'Data user berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $user = UserModel::with('level')->findOrFail($id);
        return view('user.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user = UserModel::findOrFail($id);
        $levels = LevelModel::all();
        return view('user.edit', compact('user', 'levels'));
    }

    public function update(UserRequest $request, string $id)
    {
        UserModel::findOrFail($id)->update($this->tanpaPasswordKosong($request->validated()));
        return redirect()->route('user.index')->with('success', 'Data user berhasil diubah');
    }

    public function destroy(string $id)
    {
        $user = UserModel::find($id);
        if (!$user) {
            return redirect()->route('user.index')->with('error', 'Data user tidak ditemukan');
        }

        try {
            $user->delete();
            return redirect()->route('user.index')->with('success', 'Data user berhasil dihapus');
        } catch (QueryException $e) {
            return redirect()->route('user.index')->with('error', 'Data user gagal dihapus karena masih terkait dengan data lain');
        }
    }

    // ==================== AJAX MODAL (JOBSHEET 06) ====================

    public function create_ajax()
    {
        return view('user.create_ajax', ['levels' => LevelModel::all()]);
    }

    public function store_ajax(UserRequest $request)
    {
        UserModel::create($request->validated());
        return response()->json(['message' => 'Data user berhasil ditambahkan']);
    }

    public function show_ajax(string $id)
    {
        return view('user.show_ajax', ['user' => UserModel::with('level')->findOrFail($id)]);
    }

    public function edit_ajax(string $id)
    {
        return view('user.edit_ajax', [
            'user'   => UserModel::findOrFail($id),
            'levels' => LevelModel::all(),
        ]);
    }

    public function update_ajax(UserRequest $request, string $id)
    {
        UserModel::findOrFail($id)->update($this->tanpaPasswordKosong($request->validated()));
        return response()->json(['message' => 'Data user berhasil diubah']);
    }

    public function delete_ajax(string $id)
    {
        $user = UserModel::findOrFail($id);

        try {
            $user->delete();
            return response()->json(['message' => 'Data user berhasil dihapus']);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Data user gagal dihapus karena masih digunakan pada data lain',
            ], 409);
        }
    }

    public function check_username(Request $request)
    {
        $dipakai = UserModel::where('username', $request->username)
            ->when($request->ignore, fn ($query, $id) => $query->where('user_id', '!=', $id))
            ->exists();

        return response()->json($dipakai ? 'Username sudah digunakan.' : true);
    }

    // Password yang dikosongkan saat edit berarti tidak diubah
    private function tanpaPasswordKosong(array $data): array
    {
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        return $data;
    }
}