@extends('layouts.guest_layout')
@section('content')
        <div class="bg-white shadow-lg rounded-xl w-full max-w-3xl p-8 mx-auto mt-10">
            <h1 class="text-2xl font-bold text-blue-600 mb-6 text-center">
                Création son support
            </h1>

            <!-- Step indicators -->
            <div class="flex justify-between mb-6">
                <div id="step-indicator" class="w-full flex justify-between">
                    @for ($i = 1; $i <= 6; $i++)
                        <div class="step w-1/6 text-center font-semibold {{ $i === 1 ? 'text-blue-600' : 'text-gray-400' }}">
                            {{ $i }}
                        </div>
                    @endfor
                </div>
            </div>

            <form id="multiStepForm" action="{{ route('clients.store') }}" method="POST" class="space-y-4"
                enctype="multipart/form-data">
                @csrf

                <!-- Step 1 -->
                <div class="step-content">
                    <div>
                        <label for="nom" class="block text-gray-700 mb-1">Nom</label>
                        <input type="text" id="nom" name="nom" required
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                    <div>
                        <label for="prenom" class="block text-gray-700 mb-1">Prénom</label>
                        <input type="text" id="prenom" name="prenom" required
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 mb-1">Email</label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                    <div>
                        <label for="telephone" class="block text-gray-700 mb-1">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" required
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="step-content hidden">
                    <div>
                        <label class="block text-gray-700 mb-1">Activité principale de votre société</label>
                        <input type="text" name="activite_principale" required
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1">Ajouter toutes les activités</label>
                        <textarea name="activites" required
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-gray-700 mb-1">Nom de votre société (3 choix possibles)</label>
                        <input type="text" name="societe1" placeholder="Choix 1"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                        <input type="text" name="societe2" placeholder="Choix 2"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        <input type="text" name="societe3" placeholder="Choix 3"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="step-content hidden">
                    <div>
                        <label class="block text-gray-700 mb-1">Nombre total les Parts</label>
                        <input type="number" name="total_parents" required
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                </div>

                <!-- Step 4 - Associés -->
                <div class="step-content hidden">
                    <div id="associes-container" class="space-y-4">
                        <div class="associe border border-gray-300 rounded-lg p-4 relative bg-gray-50">
                            <button type="button" onclick="removeAssocie(this)"
                                class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-lg">✖</button>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 mb-1">Nom</label>
                                    <input type="text" name="associe_nom[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-1">Prénom</label>
                                    <input type="text" name="associe_prenom[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-1">Type de pièce</label>
                                    <input type="text" name="associe_type_piece[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-1">Numéro de pièce</label>
                                    <input type="text" name="associe_numero_piece[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-gray-700 mb-1">Upload du fichier (optionnel)</label>
                                    <input type="file" name="associe_file[]"
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="button" id="addAssocieBtn"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">➕ Ajouter un
                            associé</button>
                    </div>
                </div>

                <!-- Step 5 - Gérons -->
                <div class="step-content hidden">
                    <div id="gerons-container" class="space-y-4">
                        <div class="geron border border-gray-300 rounded-lg p-4 relative bg-gray-50">
                            <button type="button" onclick="removeGeron(this)"
                                class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-lg">✖</button>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 mb-1">Nom</label>
                                    <input type="text" name="geron_nom[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-1">Prénom</label>
                                    <input type="text" name="geron_prenom[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-1">Numéro de pièce</label>
                                    <input type="text" name="geron_numero_piece[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-1">Type de pièce</label>
                                    <input type="text" name="geron_type_piece[]" required
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-gray-700 mb-1">Upload du fichier</label>
                                    <input type="file" name="geron_file[]"
                                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="button" id="addGeronBtn"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">➕ Ajouter un
                            géron</button>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="step-content hidden">
                    <div>
                        <label class="block text-gray-700 mb-1">Ajouter une description ou remarques sur votre création</label>
                        <textarea name="description"
                            class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex justify-between mt-6">
                    <button type="button" id="prevBtn"
                        class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition"
                        onclick="nextPrev(-1)">Précédent</button>
                    <button type="button" id="nextBtn"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                        onclick="nextPrev(1)">Suivant</button>
                </div>
            </form>
        </div>

        <script>
            let currentStep = 0;
            const steps = document.querySelectorAll(".step-content");
            const form = document.getElementById("multiStepForm");

            showStep(currentStep);

            function showStep(n) {
                steps.forEach((step, index) => {
                    step.classList.add("hidden");
                    document.querySelectorAll(".step")[index].classList.remove("text-blue-600");
                    document.querySelectorAll(".step")[index].classList.add("text-gray-400");
                });
                steps[n].classList.remove("hidden");
                document.querySelectorAll(".step")[n].classList.add("text-blue-600");
                document.querySelectorAll(".step")[n].classList.remove("text-gray-400");

                document.getElementById("prevBtn").style.display = n == 0 ? "none" : "inline-block";
                const nextBtn = document.getElementById("nextBtn");
                nextBtn.innerHTML = n == steps.length - 1 ? "Soumettre" : "Suivant";
            }

            function nextPrev(n) {
                const inputs = steps[currentStep].querySelectorAll("input, textarea");
                for (let input of inputs) {
                    if (!input.checkValidity()) {
                        input.reportValidity();
                        return false;
                    }
                }

                currentStep += n;

                if (currentStep >= steps.length) {
                    form.submit();
                    return false;
                }

                showStep(currentStep);
            }

            document.getElementById("addAssocieBtn").addEventListener("click", () => {
                const container = document.getElementById("associes-container");
                const clone = container.firstElementChild.cloneNode(true);
                clone.querySelectorAll("input").forEach(input => input.value = "");
                container.appendChild(clone);
            });
            function removeAssocie(button) { button.parentElement.remove(); }

            document.getElementById("addGeronBtn").addEventListener("click", () => {
                const container = document.getElementById("gerons-container");
                const clone = container.firstElementChild.cloneNode(true);
                clone.querySelectorAll("input").forEach(input => input.value = "");
                container.appendChild(clone);
            });
            function removeGeron(button) { button.parentElement.remove(); }
        </script>
@endsection
