<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Fil d'Ariane -->
            <Breadcrumb :items="breadcrumbItems" />

            <!-- Contenu principal -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                <!-- Colonne gauche : Image -->
                <div>
                    <div class="bg-tech-card rounded-2xl overflow-hidden border border-tech-border">
                        <img 
                            :src="laptop.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800'" 
                            :alt="laptop.name"
                            class="w-full h-96 object-cover"
                        />
                    </div>
                    
                    <!-- Miniatures (simulation) -->
                    <div class="flex gap-3 mt-4">
                        <div 
                            v-for="i in 4" 
                            :key="i"
                            class="w-20 h-20 bg-tech-card rounded-lg border-2 overflow-hidden cursor-pointer transition-all"
                            :class="i === 1 ? 'border-novice-primary' : 'border-tech-border hover:border-gray-500'"
                        >
                            <img 
                                :src="laptop.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=200'" 
                                :alt="laptop.name"
                                class="w-full h-full object-cover"
                            />
                        </div>
                    </div>
                </div>

                <!-- Colonne droite : Informations -->
                <div>
                    <!-- Marque -->
                    <p class="text-novice-primary font-medium mb-2">{{ laptop.brand }}</p>
                    
                    <!-- Nom -->
                    <h1 class="text-3xl font-bold text-white mb-4">{{ laptop.name }}</h1>
                    
                    <!-- Badge usage -->
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-3 py-1 bg-novice-primary/20 text-novice-primary text-sm font-medium rounded-full">
                            {{ getUsageLabel(laptop.usage_type) }}
                        </span>
                        <span class="px-3 py-1 bg-tech-darker text-gray-300 text-sm rounded-full">
                            Score : {{ laptop.performance_score }}/100
                        </span>
                    </div>

                    <!-- Prix -->
                    <div class="mb-6">
                        <p class="text-4xl font-bold text-novice-primary">{{ formatPrice(laptop.price) }}</p>
                        <p class="text-gray-400 text-sm mt-1">Prix TTC</p>
                    </div>

                    <!-- Points forts -->
                    <div class="bg-tech-card rounded-xl p-4 border border-tech-border mb-6">
                        <h3 class="text-white font-semibold mb-3 flex items-center gap-2">
                            <StarIcon class="w-5 h-5 text-yellow-400" />
                            Les points forts
                        </h3>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-2 text-gray-300">
                                <CheckIcon class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" />
                                <span>{{ getProcessorHighlight() }}</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-300">
                                <CheckIcon class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" />
                                <span>Écran {{ laptop.screen_size }}" {{ laptop.screen_type }} pour un confort visuel optimal</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-300">
                                <CheckIcon class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" />
                                <span>{{ laptop.ram_size }} Go de RAM {{ laptop.ram_type }} pour une fluidité maximale</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-300">
                                <CheckIcon class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" />
                                <span>{{ laptop.battery_life }}h d'autonomie pour travailler en mobilité</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex gap-4">
                        <button 
                            @click="toggleComparison"
                            :class="[
                                'flex-1 py-3 px-6 font-medium rounded-xl transition-all flex items-center justify-center gap-2',
                                isInComparison 
                                    ? 'bg-green-500 text-white' 
                                    : 'bg-novice-primary text-white hover:bg-novice-primary/90'
                            ]"
                        >
                            <ArrowsRightLeftIcon class="w-5 h-5" />
                            {{ isInComparison ? 'Ajouté à la comparaison' : 'Ajouter à la comparaison' }}
                        </button>
                        <button class="py-3 px-6 bg-tech-card border border-tech-border text-white font-medium rounded-xl hover:border-novice-primary transition-all">
                            <HeartIcon class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Section Description -->
            <div class="bg-tech-card rounded-2xl border border-tech-border p-6 mb-8">
                <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <DocumentTextIcon class="w-6 h-6 text-novice-primary" />
                    Description
                </h2>
                <div class="text-gray-300 leading-relaxed space-y-4">
                    <p>{{ getDescription() }}</p>
                    <p>{{ getDescriptionDetails() }}</p>
                </div>
            </div>

            <!-- Section Caractéristiques techniques -->
            <!-- Section Caractéristiques techniques -->
<div class="bg-tech-card rounded-2xl border border-tech-border p-6 mb-8">
    <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
        <CpuChipIcon class="w-6 h-6 text-novice-primary" />
        Caractéristiques techniques
    </h2>

    <!-- Grille des catégories -->
    <div class="space-y-6">
        
        <!-- Performance -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <BoltIcon class="w-5 h-5" />
                Performance
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Processeur</span>
                    <span class="text-white font-medium">{{ laptop.processor?.name || 'N/A' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Fabricant processeur</span>
                    <span class="text-white">{{ laptop.processor?.brand || 'N/A' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Nombre de cœurs</span>
                    <span class="text-white">{{ laptop.processor?.cores || 'N/A' }} cœurs</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Fréquence de base</span>
                    <span class="text-white">{{ laptop.processor?.base_clock || 'N/A' }} GHz</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Fréquence Turbo</span>
                    <span class="text-white">{{ laptop.processor?.boost_clock || 'N/A' }} GHz</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Score performance</span>
                    <span class="text-novice-primary font-medium">{{ laptop.processor?.performance_score || laptop.performance_score }}/100</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Mémoire vive (RAM)</span>
                    <span class="text-white font-medium">{{ laptop.ram_size }} Go</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Type de mémoire</span>
                    <span class="text-white">{{ laptop.ram_type }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Fréquence mémoire</span>
                    <span class="text-white">{{ laptop.ram_speed || '3200' }} MHz</span>
                </div>
            </div>
            <p class="text-white-500 text-sm mt-3 italic">
                💡 Un nombre de cœurs important vous permettra d'effectuer plus de tâches en simultané. Une grande capacité de RAM rend l'ordinateur plus réactif.
            </p>
        </div>

        <!-- Stockage -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <CircleStackIcon class="w-5 h-5" />
                Stockage
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Capacité totale</span>
                    <span class="text-white font-medium">{{ formatStorage(laptop.storage_size) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Type de stockage</span>
                    <span class="text-white">{{ laptop.storage_type }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Avantage</span>
                    <span class="text-white">{{ getStorageAdvantage() }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Équivalent photos</span>
                    <span class="text-white">~{{ getPhotoCapacity() }} photos</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Lecteur de carte mémoire</span>
                    <span class="text-white">{{ laptop.card_reader ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Lecteur/Graveur DVD</span>
                    <span class="text-white">{{ laptop.optical_drive ? 'Oui' : 'Non' }}</span>
                </div>
            </div>
        </div>

        <!-- Performance graphique -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <SparklesIcon class="w-5 h-5" />
                Performance graphique
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Type de carte graphique</span>
                    <span class="text-white">{{ laptop.graphics_card ? 'Dédiée' : 'Intégrée au processeur' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Contrôleur graphique</span>
                    <span class="text-white font-medium">{{ laptop.graphics_card?.name || getIntegratedGPU() }}</span>
                </div>
                <div v-if="laptop.graphics_card" class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Mémoire vidéo (VRAM)</span>
                    <span class="text-white">{{ laptop.graphics_card?.vram || 'N/A' }} Go</span>
                </div>
                <div v-if="laptop.graphics_card" class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Score performance GPU</span>
                    <span class="text-novice-primary font-medium">{{ laptop.graphics_card?.performance_score || 'N/A' }}/100</span>
                </div>
            </div>
            <p class="text-white-500 text-sm mt-3 italic">
                💡 {{ getGPUAdvice() }}
            </p>
        </div>

        <!-- Écran -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <ComputerDesktopIcon class="w-5 h-5" />
                Écran
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Taille de l'écran</span>
                    <span class="text-white font-medium">{{ laptop.screen_size }} pouces ({{ getScreenCm() }} cm)</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Résolution</span>
                    <span class="text-white">{{ laptop.screen_resolution || '1920 x 1080 pixels (Full HD)' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Type de dalle</span>
                    <span class="text-white">{{ laptop.screen_type }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Taux de rafraîchissement</span>
                    <span class="text-white">{{ laptop.refresh_rate || '60' }} Hz</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Écran tactile</span>
                    <span class="text-white">{{ laptop.touchscreen ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Anti-reflets</span>
                    <span class="text-white">{{ laptop.anti_glare ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Webcam intégrée</span>
                    <span class="text-white">{{ laptop.webcam !== false ? 'Oui' : 'Non' }}</span>
                </div>
            </div>
        </div>

        <!-- Connectivité -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <WifiIcon class="w-5 h-5" />
                Connectivité sans fil
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Norme WiFi</span>
                    <span class="text-white">{{ laptop.wifi || 'WiFi 6 (802.11ax)' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Bluetooth</span>
                    <span class="text-white">{{ laptop.bluetooth || '5.0' }}</span>
                </div>
            </div>
        </div>

        <!-- Connectique -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <LinkIcon class="w-5 h-5" />
                Connectique (Ports)
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Ports USB-A (USB 3.0)</span>
                    <span class="text-white">{{ laptop.usb_a_ports || '2' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Ports USB-C</span>
                    <span class="text-white">{{ laptop.usb_c_ports || '1' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Port HDMI</span>
                    <span class="text-white">{{ laptop.hdmi_ports || '1' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Prise casque/micro</span>
                    <span class="text-white">{{ laptop.audio_jack !== false ? 'Oui (combo)' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Port Ethernet (RJ45)</span>
                    <span class="text-white">{{ laptop.ethernet_port ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Thunderbolt</span>
                    <span class="text-white">{{ laptop.thunderbolt ? 'Oui' : 'Non' }}</span>
                </div>
            </div>
        </div>

        <!-- Autonomie et alimentation -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <BatteryIcon class="w-5 h-5" />
                Autonomie et alimentation
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Autonomie annoncée</span>
                    <span class="text-white font-medium">Jusqu'à {{ laptop.battery_life }} heures</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Capacité batterie</span>
                    <span class="text-white">{{ laptop.battery_capacity || 'N/A' }} Wh</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Charge rapide</span>
                    <span class="text-white">{{ laptop.fast_charging ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Chargeur inclus</span>
                    <span class="text-white">Oui</span>
                </div>
            </div>
            <p class="text-white-500 text-sm mt-3 italic">
                💡 L'autonomie indiquée est donnée à titre indicatif et peut varier en fonction de l'utilisation réelle de l'appareil.
            </p>
        </div>

        <!-- Logiciels -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <WindowIcon class="w-5 h-5" />
                Logiciels
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Système d'exploitation</span>
                    <span class="text-white font-medium">{{ laptop.os || 'Windows 11 Famille' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Logiciels fournis</span>
                    <span class="text-white">{{ laptop.included_software || 'Pack Office (essai)' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Antivirus pré-installé</span>
                    <span class="text-white">{{ laptop.antivirus || 'Essai 30 jours' }}</span>
                </div>
            </div>
        </div>

        <!-- Sécurité -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <ShieldCheckIcon class="w-5 h-5" />
                Sécurité et confidentialité
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Lecteur d'empreintes</span>
                    <span class="text-white">{{ laptop.fingerprint_reader ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Reconnaissance faciale</span>
                    <span class="text-white">{{ laptop.face_recognition ? 'Oui (Windows Hello)' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Cache webcam</span>
                    <span class="text-white">{{ laptop.webcam_cover ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Puce TPM</span>
                    <span class="text-white">{{ laptop.tpm ? 'Oui (TPM 2.0)' : 'Non' }}</span>
                </div>
            </div>
        </div>

        <!-- Équipements -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <KeyboardIcon class="w-5 h-5" />
                Équipements
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Type de clavier</span>
                    <span class="text-white">{{ laptop.keyboard_type || 'AZERTY français' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Rétroéclairage clavier</span>
                    <span class="text-white">{{ laptop.backlit_keyboard ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Pavé numérique</span>
                    <span class="text-white">{{ laptop.numpad ? 'Oui' : 'Non' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Pavé tactile</span>
                    <span class="text-white">Oui (multipoint)</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Haut-parleurs</span>
                    <span class="text-white">{{ laptop.speakers || 'Stéréo intégrés' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Microphone</span>
                    <span class="text-white">{{ laptop.microphone !== false ? 'Oui (intégré)' : 'Non' }}</span>
                </div>
            </div>
        </div>

        <!-- Dimensions et poids -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <ScaleIcon class="w-5 h-5" />
                Dimensions et poids
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Poids</span>
                    <span class="text-white font-medium">{{ laptop.weight }} kg</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Catégorie</span>
                    <span class="text-white">{{ getWeightCategory() }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Dimensions (L x P x H)</span>
                    <span class="text-white">{{ laptop.dimensions || 'N/A' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Couleur</span>
                    <span class="text-white">{{ laptop.color || 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- Garantie et informations -->
        <div class="bg-tech-darker rounded-xl p-5">
            <h3 class="text-novice-primary font-semibold mb-4 flex items-center gap-2 text-lg">
                <InformationCircleIcon class="w-5 h-5" />
                Informations complémentaires
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Marque</span>
                    <span class="text-white font-medium">{{ laptop.brand }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Référence</span>
                    <span class="text-white">{{ laptop.reference || laptop.name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Garantie</span>
                    <span class="text-white">{{ laptop.warranty || '2 ans' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-tech-border">
                    <span class="text-gray-400">Usage recommandé</span>
                    <span class="text-white">{{ getUsageLabel(laptop.usage_type) }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

            <!-- Barres de performance -->
            <div class="bg-tech-card rounded-2xl border border-tech-border p-6 mb-8">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <ChartBarIcon class="w-6 h-6 text-novice-primary" />
                    Évaluation des performances
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Performance globale -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-white font-medium">Performance globale</span>
                            <span class="text-novice-primary font-bold">{{ laptop.performance_score }}/100</span>
                        </div>
                        <div class="h-3 bg-tech-darker rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-gradient-to-r from-novice-primary to-blue-400 rounded-full transition-all"
                                :style="{ width: laptop.performance_score + '%' }"
                            ></div>
                        </div>
                        <p class="text-white-500 text-sm mt-1">{{ getPerformanceDescription() }}</p>
                    </div>

                    <!-- Autonomie -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-white font-medium">Autonomie</span>
                            <span class="text-green-400 font-bold">{{ laptop.battery_life }}h</span>
                        </div>
                        <div class="h-3 bg-tech-darker rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-gradient-to-r from-green-500 to-emerald-400 rounded-full transition-all"
                                :style="{ width: (laptop.battery_life / 20 * 100) + '%' }"
                            ></div>
                        </div>
                        <p class="text-white-500 text-sm mt-1">{{ getAutonomyDescription() }}</p>
                    </div>

                    <!-- Portabilité -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-white font-medium">Portabilité</span>
                            <span class="text-purple-400 font-bold">{{ getPortabilityScore() }}/100</span>
                        </div>
                        <div class="h-3 bg-tech-darker rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-gradient-to-r from-purple-500 to-pink-400 rounded-full transition-all"
                                :style="{ width: getPortabilityScore() + '%' }"
                            ></div>
                        </div>
                        <p class="text-white-500 text-sm mt-1">{{ getPortabilityDescription() }}</p>
                    </div>

                    <!-- Rapport qualité/prix -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-white font-medium">Rapport qualité/prix</span>
                            <span class="text-yellow-400 font-bold">{{ getValueScore() }}/100</span>
                        </div>
                        <div class="h-3 bg-tech-darker rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-gradient-to-r from-yellow-500 to-orange-400 rounded-full transition-all"
                                :style="{ width: getValueScore() + '%' }"
                            ></div>
                        </div>
                        <p class="text-white-500 text-sm mt-1">{{ getValueDescription() }}</p>
                    </div>
                </div>
            </div>

            <!-- Bouton retour -->
            <div class="text-center pb-24">
                <a 
                    href="/novice" 
                    class="inline-flex items-center gap-2 px-6 py-3 bg-tech-card border border-tech-border text-white rounded-xl hover:border-novice-primary transition-all"
                >
                    <ArrowLeftIcon class="w-5 h-5" />
                    Retour à la liste
                </a>
            </div>
        </div>

        <!-- Barre de comparaison flottante -->
        <Teleport to="body">
            <Transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="translate-y-full opacity-0"
                enter-to-class="translate-y-0 opacity-100"
                leave-active-class="transition ease-in duration-200"
                leave-from-class="translate-y-0 opacity-100"
                leave-to-class="translate-y-full opacity-0"
            >
                <div 
                    v-if="comparisonList.length > 0"
                    class="fixed bottom-0 left-0 right-0 bg-tech-card border-t border-tech-border shadow-2xl z-40"
                >
                    <div class="max-w-7xl mx-auto px-4 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <!-- Produits sélectionnés -->
                                <div 
                                    v-for="item in comparisonList" 
                                    :key="item.id"
                                    class="flex items-center gap-3 bg-tech-darker rounded-lg px-4 py-2"
                                >
                                    <div class="w-12 h-12 bg-tech-card rounded flex items-center justify-center overflow-hidden">
                                        <img 
                                            :src="item.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=100'"
                                            :alt="item.name"
                                            class="w-full h-full object-cover"
                                        />
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-white">{{ item.name }}</p>
                                        <p class="text-xs text-novice-primary">{{ formatPrice(item.price) }}</p>
                                    </div>
                                    <button 
                                        @click="removeFromComparison(item.id)"
                                        class="ml-2 text-gray-400 hover:text-white"
                                    >
                                        <XMarkIcon class="w-5 h-5" />
                                    </button>
                                </div>

                                <!-- Placeholder si 1 seul sélectionné -->
                                <div 
                                    v-if="comparisonList.length === 1"
                                    class="flex items-center gap-3 border-2 border-dashed border-tech-border rounded-lg px-4 py-2 text-gray-500"
                                >
                                    <PlusIcon class="w-6 h-6" />
                                    <span class="text-sm">Sélectionnez un 2ème produit</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <!-- Bouton vider -->
                                <button
                                    @click="clearComparison"
                                    class="px-4 py-2 text-sm text-gray-400 hover:text-white transition-all"
                                >
                                    Vider
                                </button>

                                <!-- Bouton lancer la comparaison -->
                                <button
                                    :disabled="comparisonList.length < 2"
                                    :class="[
                                        'px-6 py-2 rounded-xl font-medium flex items-center gap-2 transition-all',
                                        comparisonList.length >= 2 
                                            ? 'bg-novice-primary text-white hover:bg-novice-primary/90' 
                                            : 'bg-gray-600 text-gray-400 cursor-not-allowed'
                                    ]"
                                    @click="openComparison"
                                >
                                    <ScaleIcon class="w-5 h-5" />
                                    Lancer la comparaison
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>

        <!-- Modal de comparaison -->
        <ComparisonModal 
            v-if="comparisonList.length === 2"
            :is-open="showComparison"
            :laptop1="comparisonList[0]"
            :laptop2="comparisonList[1]"
            @close="showComparison = false"
        />
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AppLayout from '@/Components/Layout/AppLayout.vue';
import Breadcrumb from '@/Components/Navigation/Breadcrumb.vue';
import { HomeIcon } from '@heroicons/vue/24/outline';
import ComparisonModal from '@/Components/Comparison/ComparisonModal.vue';
import { 
    StarIcon,
    CheckIcon,
    ArrowsRightLeftIcon,
    HeartIcon,
    DocumentTextIcon,
    CpuChipIcon,
    CircleStackIcon,
    ComputerDesktopIcon,
    SparklesIcon,
    BoltIcon,
    ChartBarIcon,
    ArrowLeftIcon,
    XMarkIcon,
    PlusIcon,
    ScaleIcon,
    WifiIcon,
    LinkIcon,
    ShieldCheckIcon,
    InformationCircleIcon
} from '@heroicons/vue/24/outline';

// Icônes personnalisées (simulées avec des emojis ou autres icônes)
const BatteryIcon = BoltIcon;
const WindowIcon = ComputerDesktopIcon;
const KeyboardIcon = ComputerDesktopIcon;

const props = defineProps({
    laptop: Object,
});

// État local
const comparisonList = ref([]);
const showComparison = ref(false);

// Fil d'Ariane
const breadcrumbItems = computed(() => [
    { label: 'Accueil', href: '/', icon: HomeIcon },
    { label: 'Mode Novice', href: '/novice' },
    { label: 'Nos PC Portables', href: '/novice' },
    { label: props.laptop.name },
]);

// Computed
const isInComparison = computed(() => {
    return comparisonList.value.some(l => l.id === props.laptop.id);
});

// Charger la liste de comparaison depuis localStorage
onMounted(() => {
    const stored = localStorage.getItem('comparisonList');
    if (stored) {
        try {
            comparisonList.value = JSON.parse(stored);
        } catch (e) {
            comparisonList.value = [];
        }
    }
});

// Méthodes
const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

const formatStorage = (size) => {
    return size >= 1000 ? (size / 1000) + ' To' : size + ' Go';
};

const getUsageLabel = (usage) => {
    const labels = {
        gaming: '🎮 Gaming',
        bureautique: '💼 Bureautique',
        creatif: '🎨 Créatif',
        all: '🔄 Polyvalent',
    };
    return labels[usage] || 'Polyvalent';
};

const getProcessorHighlight = () => {
    const score = props.laptop.performance_score || 50;
    const processor = props.laptop.processor?.name || 'Processeur performant';
    if (score >= 90) return `${processor} - Puissance exceptionnelle pour les tâches les plus exigeantes`;
    if (score >= 75) return `${processor} - Excellent pour le multitâche et les applications professionnelles`;
    if (score >= 60) return `${processor} - Idéal pour le gaming et la création`;
    return `${processor} - Parfait pour un usage quotidien`;
};

const getDescription = () => {
    const brand = props.laptop.brand;
    const name = props.laptop.name;
    const processor = props.laptop.processor?.name || 'son processeur performant';
    const ram = props.laptop.ram_size;
    const storage = props.laptop.storage_size;
    
    return `Le ${name} de ${brand} est équipé d'un processeur ${processor}, offrant des performances exceptionnelles pour toutes vos tâches quotidiennes. Avec ${ram} Go de mémoire vive et un stockage ${props.laptop.storage_type} de ${storage} Go, il garantit une réactivité et une rapidité accrues pour toutes vos applications.`;
};

const getDescriptionDetails = () => {
    const screen = props.laptop.screen_size;
    const screenType = props.laptop.screen_type;
    const battery = props.laptop.battery_life;
    const weight = props.laptop.weight;
    
    return `Son écran ${screenType} de ${screen} pouces offre un confort visuel optimal, idéal pour le travail comme pour le divertissement. Avec une autonomie de ${battery} heures et un poids de seulement ${weight} kg, cet ordinateur est conçu pour vous accompagner partout.`;
};

const getPhotoCapacity = () => {
    const photos = Math.round(props.laptop.storage_size * 400);
    return photos.toLocaleString('fr-FR');
};

const getWeightCategory = () => {
    const weight = props.laptop.weight;
    if (weight <= 1.3) return '🪶 Ultra-léger';
    if (weight <= 1.8) return 'Léger';
    if (weight <= 2.5) return 'Standard';
    return 'Lourd';
};

const getPerformanceDescription = () => {
    const score = props.laptop.performance_score;
    if (score >= 90) return 'Performances exceptionnelles pour les tâches les plus exigeantes';
    if (score >= 75) return 'Excellent pour le multitâche et les applications professionnelles';
    if (score >= 60) return 'Très bon pour le gaming et la création de contenu';
    if (score >= 40) return 'Idéal pour un usage bureautique et multimédia';
    return 'Adapté aux tâches du quotidien';
};

const getAutonomyDescription = () => {
    const hours = props.laptop.battery_life;
    if (hours >= 15) return 'Autonomie exceptionnelle pour une journée complète';
    if (hours >= 10) return 'Excellente autonomie pour travailler en mobilité';
    if (hours >= 6) return 'Bonne autonomie pour une demi-journée';
    return 'Autonomie standard, prévoir un chargeur';
};

const getPortabilityScore = () => {
    const weight = props.laptop.weight;
    const screen = props.laptop.screen_size;
    let score = 100;
    score -= (weight - 1) * 20;
    score -= (screen - 13) * 5;
    return Math.max(0, Math.min(100, Math.round(score)));
};

const getPortabilityDescription = () => {
    const score = getPortabilityScore();
    if (score >= 80) return 'Ultra-portable, parfait pour les déplacements';
    if (score >= 60) return 'Bon équilibre entre portabilité et confort';
    if (score >= 40) return 'Adapté à un usage semi-nomade';
    return 'Conçu pour un usage principalement sédentaire';
};

const getValueScore = () => {
    const price = props.laptop.price;
    const performance = props.laptop.performance_score;
    const ratio = (performance / price) * 1000;
    return Math.min(100, Math.round(ratio * 10));
};

const getValueDescription = () => {
    const score = getValueScore();
    if (score >= 80) return 'Excellent rapport qualité/prix';
    if (score >= 60) return 'Bon rapport qualité/prix';
    if (score >= 40) return 'Rapport qualité/prix correct';
    return 'Produit premium, investissement à long terme';
};

const getStorageAdvantage = () => {
    const type = props.laptop.storage_type?.toUpperCase();
    if (type?.includes('NVME') || type?.includes('PCIE')) {
        return 'SSD NVMe ultra-rapide';
    }
    if (type?.includes('SSD')) {
        return 'SSD pour plus de rapidité';
    }
    return 'Stockage standard';
};

const getIntegratedGPU = () => {
    const processor = props.laptop.processor?.name || '';
    if (processor.includes('Intel')) {
        if (processor.includes('Core Ultra')) return 'Intel Arc Graphics';
        if (processor.includes('i7') || processor.includes('i5')) return 'Intel Iris Xe Graphics';
        return 'Intel UHD Graphics';
    }
    if (processor.includes('AMD') || processor.includes('Ryzen')) {
        return 'AMD Radeon Graphics';
    }
    return 'Graphiques intégrés';
};

const getGPUAdvice = () => {
    if (props.laptop.graphics_card) {
        return 'Carte graphique dédiée idéale pour le gaming et la création de contenu.';
    }
    const score = props.laptop.performance_score || 50;
    if (score >= 70) {
        return 'Les graphiques intégrés sont suffisants pour la bureautique et les jeux légers.';
    }
    return 'Les graphiques intégrés sont adaptés à un usage bureautique standard.';
};

const getScreenCm = () => {
    return Math.round(props.laptop.screen_size * 2.54);
};

const toggleComparison = () => {
    const index = comparisonList.value.findIndex(l => l.id === props.laptop.id);
    
    if (index > -1) {
        // Retirer de la comparaison
        comparisonList.value.splice(index, 1);
    } else if (comparisonList.value.length < 2) {
        // Ajouter à la comparaison
        comparisonList.value.push(props.laptop);
    }
    
    // Sauvegarder dans localStorage
    localStorage.setItem('comparisonList', JSON.stringify(comparisonList.value));
};

const removeFromComparison = (laptopId) => {
    const index = comparisonList.value.findIndex(l => l.id === laptopId);
    if (index > -1) {
        comparisonList.value.splice(index, 1);
        localStorage.setItem('comparisonList', JSON.stringify(comparisonList.value));
    }
};

const clearComparison = () => {
    comparisonList.value = [];
    localStorage.removeItem('comparisonList');
};

const openComparison = () => {
    if (comparisonList.value.length === 2) {
        showComparison.value = true;
    }
};
</script>