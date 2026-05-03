<?php
/**
 * HomeController — Page d'accueil
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home', [
            'title'        => 'Swann Phibel | Développeur Web',
            'currentPage'  => 'home',
            'customStyles' => 'body{position:relative}.navbar{z-index:10000!important}.noise-overlay{z-index:-1!important}',
        ]);
    }
}
