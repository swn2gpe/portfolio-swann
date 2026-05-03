<?php
/**
 * CertificationController — Page Certifications
 */
class CertificationController extends Controller
{
    public function index(): void
    {
        $this->render('certification', [
            'title'       => 'Certifications | Swann Phibel',
            'currentPage' => 'certification',
        ]);
    }
}
