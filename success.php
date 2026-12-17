<?php include 'header.php'; ?>

<head>
    <style>
    .success-div {
        padding: 120px 0px;
        color: white;
        font-size: 64px;

        text-align: center;
    }

    .success-section {
        background: linear-gradient(45deg, rgb(243 132 70), rgba(var(--secondary-color-rgb), 0));
        padding: 70px 0px;
    }

    @media only screen and (max-width:480px) {
        .success-div {
            padding: 30px 0px;
            color: white;
            font-size: 64px;

            text-align: center;
        }

        .success-section {
            background-color: #f38446;
            margin-top: 130px;
        }
    }
    </style>
</head>
<?php include 'navbar.php'; ?>

<section class="success-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 success-div">
                Success....
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="sec-title text-center padding">
                <div class="javascript:void(0);"><img class="success" src="success.png" class="validation"
                        style="display: initial; max-width: 100%; height: 100px; width:100px;  margin-top: 23px; ">
                    <br>
                    <h2 class="h">Your email has been sent successfully!</h2>
                    <h4 class="validation1 pb-40">(Our representative will call you shortly.)</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>