<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Nette\Utils\Random;
use Illuminate\Support\Facades\Mail;

class Authors extends Component
{
    public $name, $email, $username, $authortype, $direct_publisher;
    public $selected_author_id;
    public $blocked = 0;
    protected $listeners = [
        'resetForms',
        'deleteAuthorAction'
    ];
    public function resetForms()
    {
        $this->name = $this->email = $this->name = $this->authortype = $this->direct_publisher = null;
        $this->resetErrorBag();
    }
    public function addAuthor()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username|min:6|max:20',
            'authortype' => 'required',
            'direct_publisher' => 'required'
        ], [
            'authortype.required' => 'Choose Author Type',
            'direct_publisher.required' => 'Specify Author Publication Access',
        ]);
        if ($this->isOnline()) {
            $default_password = 12121212;
            $author = new User();
            $author->name = $this->name;
            $author->email = $this->email;
            $author->username = $this->username;
            $author->password = Hash::make($default_password);
            $author->type = $this->authortype;
            $author->direct_publish = $this->direct_publisher;
            $saved = $author->save();

            // $date = array(
            //     'name' => $this->name,
            //     'email' => $this->email,
            //     'name' => $this->name,
            //     'password' => $default_password
            // );
            // $author_email = $this->email;
            // $author_name = $this->name;
            if ($saved) {
                $this->showToaster('General Settings have been successfully updated', 'success');
            } else {
                $this->showToaster('Something went wrong', 'error');
            }
        } else {
            $this->showToaster('You are offline, check your connection and submit form again', 'error');
        }
    }
    public function isOnline($site = 'https://google.com')
    {
        if (@fopen($site, 'r')) {
            return true;
        } else {
            return false;
        }
    }
    public function editAuthor($author)
    {
        $this->selected_author_id = $author['id'];
        $this->name = $author['name'];
        $this->email = $author['email'];
        $this->username = $author['username'];
        $this->authortype = $author['type'];
        $this->direct_publisher = $author['direct_publish'];
        $this->dispatchBrowserEvent('showEditAuthorModel');
    }
    public function updateAuthor()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $this->selected_author_id,
            'username' => 'required|unique:users,username,' . $this->selected_author_id . '|min:6|max:20',
        ]);

        if ($this->selected_author_id) {
            $author = User::find($this->selected_author_id);
            $author->update([
                'name' => $this->name,
                'email' => $this->email,
                'username' => $this->username,
                'type' => $this->authortype,
                'blocked' => $this->blocked,
                'direct_publish' => $this->direct_publisher,
            ]);
            $this->showToaster('Author successfully updated', 'success');
            $this->dispatchBrowserEvent('hide_author_edit_modal');
        }
    }
    public function deleteAuthor($author)
    {
        // $this->dispatchBrowserEvent('deleteAuthor', [
        //     'title' => 'Are You Sure?',
        //     'html' => 'You want to delete this author: <br> <br>' . $author['name'] . '<br>',
        //     'id' => $author['id'],
        // ]);
        $author = User::find($author['id']);
        $author->delete();
        $this->showToaster('Author successfully Deleted', 'success');
    }

    public function deleteAuthorAction($id)
    {
        $author = User::find($id);
        $author->delete();
        $this->showToaster('Author successfully Deleted', 'info');
    }

    public function showToaster($message, $type)
    {
        return $this->dispatchBrowserEvent('showToaster', [
            'type' => $type,
            'message' => $message
        ]);
    }
    public function render()
    {
        return view('livewire.authors', [
            'authors' => User::where('type', 'admin')->orwhere('type', 'author')->get(),
        ]);
    }
}
