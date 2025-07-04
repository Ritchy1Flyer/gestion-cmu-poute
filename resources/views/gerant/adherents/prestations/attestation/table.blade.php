@foreach ($documents as $document)
    <p>
        Adhérent : {{ $document->adherent->user->nom ?? 'N/A' }} {{ $document->adherent->user->prenom ?? '' }} <br>
        Code bénéficiaire : {{ $document->code_beneficiaire }} <br>
        Date émission : {{ $document->date_emission }} <br>
        Attestations liées :
        @foreach ($document->attestations as $attestation)
            <div>
                Nature : {{ $attestation->naturePrestation }}<br>
                Part MS : {{ $attestation->partMs }} <br>
                Part Bénéficiaire : {{ $attestation->partBeneficiaire }} <br>
            </div>
        @endforeach
    </p>
@endforeach
