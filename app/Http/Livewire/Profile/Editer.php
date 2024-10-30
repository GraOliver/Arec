<?php

namespace App\Http\Livewire\Profile;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class Editer extends Component
{
    use WithFileUploads;
    public $photo;
    public $prenom;
    public $name;
    public $apropos;
    public $centreInteret;
    public $sexe;
    public $description;
    public $travail;
    public $pays;
    public $ville;
    public $adresse;
    public $phone;
    public $email;
    public $twitter;
    public $facebook;
    public $instagram;
    public $linkedin;
    public function mount(){
        if (Auth::user()) {
            $user=Auth::user();
            $this->prenom=$user->prenom;
            $this->centreInteret=$user->centre_interet;
            $this->sexe=$user->sexe;
            $this->apropos=$user->apropos;
            $this->travail=$user->job;
        }
        if (Auth::guard('institution')->user()) {
            $user=Auth::guard('institution')->user();
            $this->description=$user->description;
        }
        $this->name=$user->name;
        $this->pays=$user->pays;
        $this->ville=$user->ville;
        $this->adresse=$user->adresse;
        $this->phone=$user->phone;
        $this->email=$user->email;
        $this->twitter=$user->twt_link;
        $this->facebook=$user->fb_link;
        $this->linkedin=$user->lin_link;
        $this->instagram=$user->insta_link;
    }
    public function update(){
        $rules=[
            
            'description'=>'required|min:10|max:500',
            'photo'=>'required|mimeType:jpg,png',
        ];
        $this->photo->store('private/photos/services');
        
        $this->validate($rules);
    }
    public function render()
    {
        return view('livewire.profile.editer');
    }
}
