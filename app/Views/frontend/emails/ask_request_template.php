<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>New Ask Request</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;">

<div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden;">

    <!-- HEADER -->
    <div style="text-align:center; padding:20px; border-bottom:1px solid #eee;">
        <img src="<?= base_url('public/front/images/logo1.png'); ?>" 
             alt="Logo" 
             style="height:60px;">
    </div>

    <!-- BODY -->
    <div style="padding:25px;">
        <h2 style="color:#361655; text-align:center;">
            <?= $type == 'parent' ? 'New Parent Request' : 'New Child Request' ?>
        </h2>

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            
            <tr>
                <td style="padding:10px; font-weight:bold;">Name:</td>
                <td style="padding:10px;"><?= esc($data['name']) ?></td>
            </tr>

            <tr>
                <td style="padding:10px; font-weight:bold;">Email:</td>
                <td style="padding:10px;"><?= esc($data['email']) ?></td>
            </tr>

            <?php if ($type == 'parent'): ?>
                <tr>
                    <td style="padding:10px; font-weight:bold;">City:</td>
                    <td style="padding:10px;"><?= esc($data['city']) ?></td>
                </tr>

                <tr>
                    <td style="padding:10px; font-weight:bold;">Kids Count:</td>
                    <td style="padding:10px;"><?= esc($data['kids_count']) ?></td>
                </tr>

                <tr>
                    <td style="padding:10px; font-weight:bold;">Kids Age:</td>
                    <td style="padding:10px;"><?= esc($data['kids_age']) ?></td>
                </tr>

                <tr>
                    <td style="padding:10px; font-weight:bold;">Challenge:</td>
                    <td style="padding:10px;"><?= esc($data['challenge']) ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td style="padding:10px; font-weight:bold;">Age:</td>
                    <td style="padding:10px;"><?= esc($data['age']) ?></td>
                </tr>
            <?php endif; ?>

            <tr>
                <td style="padding:10px; font-weight:bold;">Question:</td>
                <td style="padding:10px;"><?= esc($data['question']) ?></td>
            </tr>

        </table>
    </div>

    <!-- FOOTER -->
    <div style="background:#361655; color:#fff; text-align:center; padding:12px;">
        Parent With Purpose
    </div>

</div>

</body>
</html>