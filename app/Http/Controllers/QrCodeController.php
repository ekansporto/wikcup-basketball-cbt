<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    /**
     * Generate & return QR SVG inline (for embedding in blade as img src)
     */
    public function generateSvg(int $playerId)
    {
        $player = Player::findOrFail($playerId);
        $url    = url('/pemain/' . $player->id_player);

        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        return response($result->getString(), 200, [
            'Content-Type' => 'image/svg+xml',
        ]);
    }

    /**
     * Download QR Code as SVG file
     */
    public function download(int $playerId)
    {
        $player = Player::findOrFail($playerId);
        $url    = url('/pemain/' . $player->id_player);

        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 400,
            margin: 15,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        $filename = 'qr-pemain-' . Str::slug($player->nama) . '-' . $player->id_player . '.svg';

        return response($result->getString(), 200, [
            'Content-Type'        => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Download QR for currently logged-in player (from /profil page)
     */
    public function downloadMine()
    {
        $user   = Auth::user();
        $player = Player::where('id_user', $user->id_user)->firstOrFail();

        return $this->download($player->id_player);
    }

    /**
     * Return SVG inline for logged-in player (for embedding in /profil page)
     */
    public function generateMine()
    {
        $user   = Auth::user();
        $player = Player::where('id_user', $user->id_user)->firstOrFail();

        return $this->generateSvg($player->id_player);
    }
}

