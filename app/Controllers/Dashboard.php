<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\CandidateModel;
use App\Models\VoteModel;
use App\Models\SettingModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth');
        }

        $userModel      = new UserModel();
        $candidateModel = new CandidateModel();
        $voteModel      = new VoteModel();
        $settingModel   = new SettingModel();

        // Get scheduling & results visibility settings
        $votingStart = $settingModel->getVal('voting_start', '');
        $votingEnd   = $settingModel->getVal('voting_end', '');
        $showResultsSetting = $settingModel->getVal('show_results', '0');

        $now = date('Y-m-d H:i:s');
        $votingStatus = 'active'; // active, pending, ended
        
        if (!empty($votingStart) && $now < $votingStart) {
            $votingStatus = 'pending';
        } elseif (!empty($votingEnd) && $now > $votingEnd) {
            $votingStatus = 'ended';
        }

        // Determine if results should be hidden for normal users
        $hideResultsForUser = false;
        if (session()->get('role') === 'user') {
            // Hide if admin has marked "hide" and voting has not ended yet
            if ($showResultsSetting === '0' && $votingStatus !== 'ended') {
                $hideResultsForUser = true;
            }
        }

        // Vote count per candidate
        $db = \Config\Database::connect();
        $voteResults = [];
        if (!$hideResultsForUser) {
            $voteResults = $db->table('votes')
                ->select('candidates.name, COUNT(votes.id) as total')
                ->join('candidates', 'candidates.id = votes.candidate_id')
                ->groupBy('votes.candidate_id')
                ->orderBy('total', 'DESC')
                ->get()
                ->getResultArray();
        }

        $data = [
            'title'             => 'Dashboard',
            'total_users'       => $userModel->countAllResults(),
            'total_candidates'  => $candidateModel->countAllResults(),
            'total_votes'       => $voteModel->countAllResults(),
            'vote_results'      => $voteResults,
            'voting_start'      => $votingStart,
            'voting_end'        => $votingEnd,
            'show_results'      => $showResultsSetting,
            'voting_status'     => $votingStatus,
            'hide_results'      => $hideResultsForUser,
        ];

        return view('dashboard/index', $data);
    }

    public function saveSettings()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $settingModel = new SettingModel();
        
        $start = $this->request->getVar('voting_start');
        $end = $this->request->getVar('voting_end');
        $show = $this->request->getVar('show_results') ? '1' : '0';

        // Convert ISO 8601 from datetime-local input to MySQL format
        if ($start) {
            $start = date('Y-m-d H:i:s', strtotime($start));
        }
        if ($end) {
            $end = date('Y-m-d H:i:s', strtotime($end));
        }

        $settingModel->setVal('voting_start', $start ?? '');
        $settingModel->setVal('voting_end', $end ?? '');
        $settingModel->setVal('show_results', $show);

        session()->setFlashdata('pesan', 'Jadwal dan pengaturan pemilihan berhasil disimpan.');
        return redirect()->to('/dashboard');
    }

}
