<h2>Nouvelle alerte de risque</h2>

<p><strong>Description :</strong> {{ $risk->description }}</p>
<p><strong>Déclaré par :</strong> {{ $risk->raised_by }} ({{ $risk->profile }})</p>
<p><strong>Lieu :</strong> {{ $risk->location }}</p>
<p><strong>Projet :</strong> {{ $risk->projet_id }}</p>
<p><strong>Criticité :</strong> {{ $risk->gravity_index * $risk->probability_index }}</p>
<p><a href="{{ url('/risks') }}">🔎 Voir les risques sur la plateforme</a></p>
