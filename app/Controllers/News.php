<?php
namespace App\Controllers;
use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;
class News extends BaseController
{
public function index()
{
$model = model(ArticleModel::class);
$data['articles'] = $model->orderBy('created_at', 'DESC')->findAll();
$data['isAdmin'] = session()->get('isLoggedIn') == true;
return view('news/index', $data);
}
public function create()
{
helper('form');
if (!session()->get('isLoggedIn')) {
return redirect()->to('/login');
}
return view('news/create');
}
public function store()
{
helper('form');
if (!session()->get('isLoggedIn')) {
return redirect()->to('/login');
}
$rules = ['title' => 'required|min_length[3]', 'content' => 'required'];
if (!$this->validate($rules)) {
return view('news/create');
}
$model = model(ArticleModel::class);
$model->save(['title' => $this->request->getPost('title'), 'content' => $this->request->getPost('content')]);
return redirect()->to('/');
}
public function show($id)
{
$model = model(ArticleModel::class);
$article = $model->find($id);
if ($article === null) {
throw new PageNotFoundException('Cannot find the news item: ' . $id);
}
$data['article'] = $article;
$data['isAdmin'] = session()->get('isLoggedIn') == true;
return view('news/show', $data);
}
public function edit($id)
{
helper('form');
if (!session()->get('isLoggedIn')) {
return redirect()->to('/login');
}
$model = model(ArticleModel::class);
$article = $model->find($id);
if ($article === null) {
throw new PageNotFoundException('Cannot find the news item: ' . $id);
}
$data['article'] = $article;
return view('news/edit', $data);
}
public function update($id)
{
helper('form');
if (!session()->get('isLoggedIn')) {
return redirect()->to('/login');
}
$model = model(ArticleModel::class);
$article = $model->find($id);
if ($article === null) {
throw new PageNotFoundException('Cannot find the news item: ' . $id);
}
$rules = ['title' => 'required|min_length[3]', 'content' => 'required'];
if (!$this->validate($rules)) {
$data['article'] = $article;
return view('news/edit', $data);
}
$model->update($id, ['title' => $this->request->getPost('title'), 'content' => $this->request->getPost('content')]);
return redirect()->to('/news/' . $id);
}
public function confirmDelete($id)
{
if (!session()->get('isLoggedIn')) {
return redirect()->to('/login');
}
$model = model(ArticleModel::class);
$article = $model->find($id);
if ($article === null) {
throw new PageNotFoundException('Cannot find the news item: ' . $id);
}
$data['article'] = $article;
return view('news/delete', $data);
}
public function delete($id)
{
if (!session()->get('isLoggedIn')) {
return redirect()->to('/login');
}
$model = model(ArticleModel::class);
$article = $model->find($id);
if ($article === null) {
throw new PageNotFoundException('Cannot find the news item: ' . $id);
}
$model->delete($id);
return redirect()->to('/');
}
}
