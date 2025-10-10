@extends('layouts.app')
@section('content')
    <div class="bg-white shadow-lg rounded-xl w-full max-w-3xl p-8">
        <h1 class="text-2xl font-bold text-blue-600 mb-6 text-center">
            Création son support
        </h1>

        <!-- Step indicators -->
        <div class="flex justify-between mb-6">
            <div id="step-indicator" class="w-full flex justify-between">
                <div class="step w-1/6 text-center font-semibold text-blue-600">1</div>
                <div class="step w-1/6 text-center font-semibold text-gray-400">2</div>
                <div class="step w-1/6 text-center font-semibold text-gray-400">3</div>
                <div class="step w-1/6 text-center font-semibold text-gray-400">4</div>
                <div class="step w-1/6 text-center font-semibold text-gray-400">5</div>
                <div class="step w-1/6 text-center font-semibold text-gray-400">6</div>
            </div>
        </div>

        <!-- Form -->
        <form id="multiStepForm" class="space-y-4">
            <!-- Step 1 -->
            <div class="step-content">
                                <!-- Nom -->
                                <div>
                                    <label for="nom" class="block text-gray-700 mb-1">Nom</label>
                                    <input type="text" id="nom" name="nom" required
                                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <!-- Prénom -->
                                <div>
                                    <label for="prenom" class="block text-gray-700 mb-1">Prénom</label>
                                    <input type="text" id="prenom" name="prenom" required
                                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-gray-700 mb-1">Email</label>
                                    <input type="email" id="email" name="email" required
                                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                </div>
                        
                                <!-- Téléphone -->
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
                    <input type="text" name="activite_principale"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Ajouter toutes les activités (respect order of
                        importance)</label>
                    <textarea name="activites"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
                </div>
                <div class="space-y-2">
                    <label class="block text-gray-700 mb-1">Nom de votre société (3 choix possibles)</label>
                    <input type="text" name="societe1" placeholder="Choix 1"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                    <input type="text" name="societe2" placeholder="Choix 2"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                    <input type="text" name="societe3" placeholder="Choix 3"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step-content hidden">
                <div>
                    <label class="block text-gray-700 mb-1">Nombre total des parents</label>
                    <input type="number" name="total_parents"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                </div>
            </div>

            <!-- Step 4 - Dynamic Associés -->
            <div class="step-content hidden">
                <div id="associes-container" class="space-y-4">
                    <!-- First associé by default -->
                    <div class="associe border border-gray-300 rounded-lg p-4 relative bg-gray-50">
                        <button type="button" onclick="removeAssocie(this)"
                            class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-lg">✖</button>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 mb-1">Nom</label>
                                <input type="text" name="associe_nom[]"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-1">Prénom</label>
                                <input type="text" name="associe_prenom[]"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-1">Type de pièce</label>
                                <input type="text" name="associe_type_piece[]"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-1">Numéro de pièce</label>
                                <input type="text" name="associe_numero_piece[]"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 mb-1">Upload du fichier (optionnel)</label>
                                <input type="file" name="associe_file[]"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="button" id="addAssocieBtn"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                        ➕ Ajouter un associé
                    </button>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="step-content hidden">
                <div>
                    <label class="block text-gray-700 mb-1">Nom</label>
                    <input type="text" name="nom5"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Prénom</label>
                    <input type="text" name="prenom5"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Numéro de pièce</label>
                    <input type="text" name="numero_piece5"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Type de pièce</label>
                    <input type="text" name="type_piece5"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Upload du fichier</label>
                    <input type="file" name="file5" class="w-full px-4 py-2 border rounded-lg shadow-sm" />
                </div>
            </div>

            <!-- Step 6 -->
            <div class="step-content hidden">
                <div>
                    <label class="block text-gray-700 mb-1">Ajouter une description ou remarques sur votre
                        création</label>
                    <textarea name="description"
                        class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="flex justify-between mt-6">
                <button type="button" id="prevBtn"
                    class="px-6 py-2 bg-gray-400 text-white rounded-lg shadow-md hover:bg-gray-500 transition"
                    onclick="nextPrev(-1)">Précédent</button>
                <button type="button" id="nextBtn"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 transition"
                    onclick="nextPrev(1)">Suivant</button>
            </div>
        </form>
    </div>

    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll(".step-content");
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
            document.getElementById("nextBtn").innerHTML =
                n == steps.length - 1 ? "Soumettre" : "Suivant";
        }

        function nextPrev(n) {
            steps[currentStep].classList.add("hidden");
            currentStep += n;
            if (currentStep >= steps.length) {
                document.getElementById("multiStepForm").submit();
                return false;
            }
            showStep(currentStep);
        }

        // Add and remove associés dynamically
        document.getElementById("addAssocieBtn").addEventListener("click", function () {
            const container = document.getElementById("associes-container");
            const associeBlock = document.createElement("div");
            associeBlock.className =
                "associe border border-gray-300 rounded-lg p-4 relative bg-gray-50";
            associeBlock.innerHTML = `
            <button type="button" onclick="removeAssocie(this)"
              class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-lg">✖</button>
            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 mb-1">Nom</label>
                <input type="text" name="associe_nom[]"
                  class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
              </div>
              <div>
                <label class="block text-gray-700 mb-1">Prénom</label>
                <input type="text" name="associe_prenom[]"
                  class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
              </div>
              <div>
                <label class="block text-gray-700 mb-1">Type de pièce</label>
                <input type="text" name="associe_type_piece[]"
                  class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
              </div>
              <div>
                <label class="block text-gray-700 mb-1">Numéro de pièce</label>
                <input type="text" name="associe_numero_piece[]"
                  class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
              </div>
              <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1">Upload du fichier (optionnel)</label>
                <input type="file" name="associe_file[]"
                  class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none" />
              </div>
            </div>`;
            container.appendChild(associeBlock);
        });

        function removeAssocie(button) {
            button.parentElement.remove();
        }
    </script>
@endsection
