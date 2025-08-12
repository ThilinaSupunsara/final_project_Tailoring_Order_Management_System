<?php

namespace App\Http\Controllers;

use App\Models\Customization__Part;
use App\Models\Customization_Category;
use App\Models\Customization_Item;
use App\Models\Customization_Part;
use App\Models\customizations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomizationController extends Controller
{
    public function index()
    {
        $customization_Item = Customization_Item::where('status', 'Publish')->get();
        return view('pages/Customization/CustomizationItem', compact('customization_Item'));
    }
    public function AdminIndex(){
        $customization_Item = Customization_Item::all();
        return view('pages\Customization\AdminCustomization',compact('customization_Item'));
    }
    public function Add_Customization_Item_Store(Request $request){

        $validated = $request->validate([
            'Item_Name' => ['required', 'string', 'max:255'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,bmp',],
        ]);

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $fileName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/Customization/Customization_Item'), $fileName);

            $validated['photo_path'] = 'uploads/Customization/Customization_Item/' . $fileName;
        }
        Customization_Item::create([
            'Item_Name' => $validated['Item_Name'],
            'photo' => $validated['photo_path'] ?? null,
        ]);

        return redirect()->back();

    }

    public function EditCustomization($id)
    {
        $ID = $id;
        $customization_Category = Customization_Category::where('customization__items_id', $id)->get();
        $customization_Part = Customization__Part::where('customization__items_id', $id)->get();

        return view('pages.Customization.EditCustomization', compact('customization_Category', 'customization_Part', 'ID'));
    }

public function AddcustomizationCategory(Request $request, $id)
{
    $validated = $request->validate([
        'Category_Name' => ['required', 'string', 'max:255'],
        'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp'],
    ]);

    if ($request->hasFile('photo')) {
        $photo = $request->file('photo');
        $fileName = time() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('uploads/Customization/Customization_Category'), $fileName);
        $validated['photo'] = 'uploads/Customization/Customization_Category/' . $fileName;
    }

    Customization_Category::create([
        'customization__items_id' => $id,
        'Category_Name' => $validated['Category_Name'],
        'photo' => $validated['photo'] ?? null,
    ]);

    return redirect()->back()->with('success', 'Customization Category added successfully!');
}

    public function Add_customization_Part_store(Request $request,$id)
    {
        $validated = $request->validate([
            'parts_Name' => ['required', 'string', 'max:255'],
            'Category_Name' => ['required', 'integer'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp'],
            'Preview_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp'],
        ]);


        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoFileName = time() . '_photo.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/Customization/Customization_Part'), $photoFileName);
            $validated['photo'] = 'uploads/Customization/Customization_Part/' . $photoFileName;
        }


        if ($request->hasFile('Preview_photo')) {
            $previewPhoto = $request->file('Preview_photo');
            $previewFileName = time() . '_preview.' . $previewPhoto->getClientOriginalExtension();
            $previewPhoto->move(public_path('uploads/Customization/Customization_Part_Preview'), $previewFileName);
            $validated['Preview_photo'] = 'uploads/Customization/Customization_Part_Preview/' . $previewFileName;
        }


        Customization__Part::create([
            'customization__categories_id' => $validated['Category_Name'],
            'customization__items_id' => $id,
            'parts_Name' => $validated['parts_Name'],
            'photo' => $validated['photo'] ?? null,
            'Preview_photo' => $validated['Preview_photo'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Customization Part added successfully!');
    }

public function showCustomization($id)
    {
        $ID = $id;
        $customization_Item = Customization_Item::where('id', $id)->first();
        $customization_Categories = Customization_Category::where('customization__items_id', $id)->with('parts')->get();

        return view('pages.Customization.Customization', compact('customization_Categories','customization_Item' ,'ID'));
    }


    public function store(Request $request ,$id)
    {
        foreach ($request->except(['_token', 'product_id']) as $category => $part) {
            if ($part) {
               customizations::create([
                    'user_id' =>Auth::id(),
                    'customization__items_id' => $id,
                    'customization__categories_id' => (int) filter_var($category, FILTER_SANITIZE_NUMBER_INT),
                    'customization__parts_id' => $part,
                ]);
            }
        }
        $customization_Item = Customization_Item::where('status', 'Publish')->get();

        return view('pages/Customization/CustomizationItem', compact('customization_Item'));
    }


    public function Previous_customization(){

    $Customizations = customizations::where('user_id', Auth::id())->get();

    $customization_Item = Customization_Item::whereIn('id',$Customizations->pluck('customization__items_id'))->get();
       return view('pages/Customization/Previous_customization' ,compact('customization_Item'));
    }


    public function showPreviousCustomization($id)
{

    $customizations = Customizations::with(['category', 'part', 'item'])
        ->where('user_id', Auth::id())
        ->where('customization__items_id', $id)
        ->get();


    if ($customizations->isNotEmpty()) {

        return view('pages.Customization.Previous_customization_view', [
            'customizations' => $customizations
        ]);
    }
    return redirect()->back()->with('error', 'No customizations found.');
}

        public function DELETEPreviousCustomization($id)
        {
            $customization = customizations::findOrFail($id);
            $customization->delete();
            return redirect()->back()->with('success', 'Previous Customization deleted successfully');
        }
        public function DELETEPreviousCustomizationItem($id)
        {
            customizations::where('customization__items_id', $id)->delete();

            $customization_Item = Customization_Item::where('status', 'Publish')->get();
            return view('pages/Customization/CustomizationItem', compact('customization_Item'));
        }

        public function toggleStatus($id)
        {
            $item = Customization_Item::findOrFail($id);


            if ($item->status === 'Publish') {
                $item->status = 'Unpublish';
            } else {
                $item->status = 'Publish';
            }

            $item->save();

            return redirect()->back()->with('success', 'Status updated successfully!');
        }


        public function DELETE_item($id)
        {
            $Customization__Part = Customization__Part::findOrFail($id);
            $Customization__Part->delete();
            return redirect()->back()->with('success', 'deleted successfully');
        }
        public function DELETE_Category($id)
        {
            $Customization_Category = Customization_Category::findOrFail($id);
            $Customization_Category->delete();
            return redirect()->back()->with('success', 'deleted successfully');
        }


        public function View($id)
        {

            $customizations = Customizations::with(['category', 'part', 'item'])
            ->where('customization__items_id', $id)
            ->get();


        if ($customizations->isNotEmpty()) {

            return view('\pages\Customization\customization_view', [
                'customizations' => $customizations
            ]);
        }
        return redirect()->back()->with('error', 'No customizations found.');

        }

        public function DeleteAdminCustomizationItems($id)
        {
            $Customization_Item = Customization_Item::findOrFail($id);
            $Customization_Item->delete();
            return redirect()->back()->with('success', 'deleted successfully');
        }

}
