<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BeanController extends Controller
{
    public function getBeanOfTheDay()
    {
        $results = DB::select('EXEC [dbo].[daily_bean]');
        $beanOfTheDay = !empty($results) ? $results[0] : null;
        return view('home', compact('beanOfTheDay'));
    }

    public function getBeanList(Request $request)
    {
        $page = (int) $request->query('page', 1);
        $perPage = 10;
        $sort = $request->query('sort', 'name');

        $direction = strtoupper($request->query('direction', 'ASC'));
        $direction = in_array($direction, ['ASC', 'DESC']) ? $direction : 'ASC';

        $beansData = DB::select(
            'EXEC [dbo].[bean_list] @PageNumber = :page, @PageSize = :perPage, @SortColumn = :sort, @SortDirection = :direction',
            [
                'page' => $page,
                'perPage' => $perPage,
                'sort' => $sort,
                'direction' => $direction
            ]
        );

        $totalCount = count($beansData) > 0 ? $beansData[0]->TotalCount : 0;

        $beans = new LengthAwarePaginator(
            collect($beansData),
            $totalCount,
            $perPage,
            $page,
            ['path' => $request->url()]
        );

        $beans->withQueryString();

        return view('catalog', compact('beans'));
    }

    public function showUpload()
    {
        $reports = DB::select('EXEC document_list');

        return view('upload', compact('reports'));
    }

    public function storeUpload(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'document' => 'required|file|mimes:pdf,doc,docx,txt,zip|max:10240',
            'author' => 'required|string|max:255',
        ]);

        $fileName = null;

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->storeAs('public/documents', $fileName);
        }

        $user = 'SYSTEM';

        DB::statement(
            'EXEC document_add ?, ?, ?, ?',
            [
                $request->input('title'),
                $fileName,
                $request->input('author'),
                $user
            ]
        );

        return redirect()->route('upload')->with('success', 'Document added successfully.');
    }
}
