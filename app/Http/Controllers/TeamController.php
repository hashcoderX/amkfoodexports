<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function addteam()
    {
        return view('admin.team.add_team');
    }

    public function create(Request $request)
    {

        $request->validate([
            'membername'  => 'required',
            'cover_image'  => 'required',
            'mytextarea'  => 'required',
        ]);

        $coverImage = time() . rand(1, 100) . '.' . $request->cover_image->extension();
        $request->cover_image->move(public_path('teamimage'), $coverImage);

        $team = new Team();

        $team->name = $request->membername;
        $team->image = $coverImage;
        $team->description = $request->mytextarea;
        $team->facebooklink = $request->twitterlink;
        $team->twitterlink = $request->twitterlink;
        $team->linkdnlink = $request->linkdnlink;

        $team->save();

        return redirect()->back();
    }

    public function listteam()
    {
        $teams = Team::paginate(10);
        return view('admin.team.team_list', ['teams' => $teams]);
    }

    public function delete(Request $request)
    {
        $id = $request->id;
        Team::where("id", $id)->delete();
    }
}
