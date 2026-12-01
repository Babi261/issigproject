<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="cssform/formstyle.css">
    <script src="cssform/formscript.js" defer></script>
    <title>PAOSITRA</title>
</head>
<body>
    <form action="{{ route('form.store')}}" method="POST" class="form">
        @csrf
        <img src="img/logo.png" alt="" width="75" height="75">
        <h1 class="text-center">ENVOI COURRIER</h1>

        <div class="progressbar">

            <div class="progress" id="progress"></div>
            <div class="progress-step progress-step-active" data-title="Courrier"></div>
            <div class="progress-step" data-title="Expéditeur"></div>
            <div class="progress-step" data-title="Déstinataire"></div>
            <div class="progress-step" data-title="Agence"></div>
        </div>


        <div class="form-step form-step-active">
            <div class="input-group">
                <label for="">Type</label>
                {{-- <input type="text" name="type" id="type"> --}}
                <select name="type" id="type" class="select" required>
                    <option value="Colis" class="valuess">COLIS</option>
                    <option value="Lettre" class="valuess">LETTRE</option>
                  </select>
            </div>
            {{-- <div class="input-group">
                <label for="">Poids</label>
                <input type="text" name="poids" id="poids">
            </div> --}}
            {{-- <div class="input-group">
                <label for="">Déscription</label>
                <input type="text" name="description" id="description">
            </div> --}}

            <div class="input-group">
                <label class="form-label" for="textAreaExample">Déscription</label>
                <textarea class="form-control" id="textAreaExample1" rows="6" cols="auto"></textarea>
              </div>



            <div class="">
                <a href="#" class="btn btn-next width-50 ml-auto">Suivant</a>
            </div>
        </div>


        <div class="form-step">
            <div class="input-group">
                <label for="">Nom éxpéditeur</label>
                <input type="text" name="nomexp" id="nomexp">
            </div>
            <div class="input-group">
                <label for="">Numéro</label>
               <input type="text" name="numexp" id="numeroexp" maxlength="10">
            </div>
            <div class="input-group">
                <label for="">Adresse</label>
                <input type="text" name="adressexp" id="adresseexp">
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Précedent</a>
                <a href="#" class="btn btn-next">Suivant</a>
            </div>
        </div>

        <div class="form-step">
            <div class="input-group">
                <label for="">Nom déstinataire</label>
                <input type="text" name="nomdes" id="nomdes">
            </div>
            <div class="input-group">
                <label for="">Numéro</label>
                <input type="text" name="numdes" id="numerodes" maxlength="10">
            </div>
            <div class="input-group">
                <label for="">Adresse</label>
                <input type="text" name="adressedes" id="adressedes">
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Précedent</a>
                <a href="#" class="btn btn-next">Suivant</a>
            </div>
        </div>


        <div class="form-step">
            <div class="input-group">
                <label for="#">Agence de dépot</label>
                <input type="text" name="agencedep" id="agencedep">
            </div>

            {{-- <div class="form-step">
                <div class="input-group">
                <label for="#">Agence de dépot</label>
                <select class="select" name="agencedep" aria-label="Default select example">
                    @foreach ($agences as $agence)
                    <option value="{{ $agence->lieu }}">{{ $agence->lieu }}</option>
                    @endforeach
                  </select>
                </div> --}}
            


            
                {{-- <div class="input-group">
                <label for="#">Agence de déstination</label>
                <select class="select" name="agencedes" aria-label="Default select example">
                    @foreach ($agences as $agence)
                    <option value="{{ $agence->lieu }}">{{ $agence->lieu }}</option>
                    @endforeach
                  </select>
                </div> --}}

                <div class="form-step">
                    <div class="input-group">
                        <label for="#">Agence de déstination</label>
                        <input type="text" name="agencedes" id="agencedep">
                    </div>


                <div class="btns-group">
                <a href="#" class="btn btn-prev">Précedent</a>
                <input type="submit" value="Valider" class="btn">
                </div>
        </div>
        </div>
    </form>
</body>
</html>






