<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Site;
use App\Models\Risk;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OCPDataSeeder extends Seeder
{
    /**
     * Données réalistes pour OCP Jorf Lasfar - El Jadida
     * Industrie chimique - Production d'acide phosphorique et engrais
     */
    public function run(): void
    {
        // ====== UTILISATEURS ======
        $admin = User::firstOrCreate(
            ['email' => 'admin@ocp.ma'],
            [
                'name' => 'Ahmed Benali',
                'password' => Hash::make('password123'),
                'role' => 'A'
            ]
        );

        $hseManager = User::firstOrCreate(
            ['email' => 'hse.manager@ocp.ma'],
            [
                'name' => 'Fatima Zahra El Amrani',
                'password' => Hash::make('password123'),
                'role' => 'A'
            ]
        );

        $technicien = User::firstOrCreate(
            ['email' => 'technicien@ocp.ma'],
            [
                'name' => 'Mohamed Tazi',
                'password' => Hash::make('password123'),
                'role' => 'U'
            ]
        );

        $operateur = User::firstOrCreate(
            ['email' => 'operateur@ocp.ma'],
            [
                'name' => 'Karim Idrissi',
                'password' => Hash::make('password123'),
                'role' => 'U'
            ]
        );

        // ====== SITES OCP JORF LASFAR ======
        $sites = [
            [
                'name' => 'Unité de Production Acide Phosphorique',
                'location' => 'Zone Industrielle Jorf Lasfar, El Jadida',
                'description' => 'Unité principale de production d\'acide phosphorique H3PO4. Capacité: 1.5 million tonnes/an.',
                'type' => 'Production',
                'status' => 'Actif',
                'responsible_id' => $hseManager->id,
            ],
            [
                'name' => 'Unité de Production Engrais DAP/MAP',
                'location' => 'Zone Industrielle Jorf Lasfar, El Jadida',
                'description' => 'Production d\'engrais phosphatés DAP (Diammonium Phosphate) et MAP (Monoammonium Phosphate).',
                'type' => 'Production',
                'status' => 'Actif',
                'responsible_id' => $hseManager->id,
            ],
            [
                'name' => 'Centrale Thermique Jorf',
                'location' => 'Zone Industrielle Jorf Lasfar, El Jadida',
                'description' => 'Centrale de cogénération électrique alimentant le complexe industriel. Capacité: 300 MW.',
                'type' => 'Énergie',
                'status' => 'Actif',
                'responsible_id' => $technicien->id,
            ],
            [
                'name' => 'Port Minéralier Jorf',
                'location' => 'Port Jorf Lasfar, El Jadida',
                'description' => 'Terminal portuaire pour l\'importation de soufre et l\'exportation d\'engrais.',
                'type' => 'Logistique',
                'status' => 'Actif',
                'responsible_id' => $operateur->id,
            ],
            [
                'name' => 'Station Traitement des Eaux',
                'location' => 'Zone Industrielle Jorf Lasfar, El Jadida',
                'description' => 'Traitement des eaux usées industrielles et recyclage. Système de dessalement.',
                'type' => 'Environnement',
                'status' => 'Actif',
                'responsible_id' => $hseManager->id,
            ],
            [
                'name' => 'Parc Stockage Soufre',
                'location' => 'Zone Industrielle Jorf Lasfar, El Jadida',
                'description' => 'Stockage de soufre solide et liquide. Capacité: 500 000 tonnes.',
                'type' => 'Stockage',
                'status' => 'Actif',
                'responsible_id' => $technicien->id,
            ],
        ];

        foreach ($sites as $siteData) {
            Site::firstOrCreate(['name' => $siteData['name']], $siteData);
        }

        // ====== RISQUES INDUSTRIELS ======
        $risks = [
            [
                'type' => 'Chimique',
                'category' => 'Exposition',
                'location' => 'Unité Acide Phosphorique - Secteur Réaction',
                'raised_by' => 'Fatima Zahra El Amrani',
                'description' => 'Risque d\'exposition aux vapeurs d\'acide phosphorique lors des opérations de maintenance. Concentration pouvant dépasser les VLE.',
                'gravity_index' => 4,
                'probability_index' => 3,
                'criticality' => 'ÉLEVÉE',
            ],
            [
                'type' => 'Incendie/Explosion',
                'category' => 'Sécurité',
                'location' => 'Parc de Stockage Soufre',
                'raised_by' => 'Mohamed Tazi',
                'description' => 'Risque d\'incendie lié au stockage de soufre liquide à haute température (140°C). Présence de sources d\'ignition potentielles.',
                'gravity_index' => 5,
                'probability_index' => 2,
                'criticality' => 'ÉLEVÉE',
            ],
            [
                'type' => 'Chimique',
                'category' => 'Environnement',
                'location' => 'Station Traitement Eaux',
                'raised_by' => 'Ahmed Benali',
                'description' => 'Risque de déversement accidentel d\'effluents acides dans le milieu naturel en cas de défaillance du système de neutralisation.',
                'gravity_index' => 4,
                'probability_index' => 2,
                'criticality' => 'Modérée',
            ],
            [
                'type' => 'Mécanique',
                'category' => 'Sécurité',
                'location' => 'Centrale Thermique - Salle des Turbines',
                'raised_by' => 'Karim Idrissi',
                'description' => 'Risque de projection de pièces en cas de rupture d\'ailettes de turbine. Maintenance préventive à renforcer.',
                'gravity_index' => 5,
                'probability_index' => 1,
                'criticality' => 'Modérée',
            ],
            [
                'type' => 'Ergonomique',
                'category' => 'Santé',
                'location' => 'Port Minéralier - Zone Chargement',
                'raised_by' => 'Fatima Zahra El Amrani',
                'description' => 'Risque de TMS liés aux manutentions manuelles répétitives lors des opérations de chargement.',
                'gravity_index' => 3,
                'probability_index' => 4,
                'criticality' => 'Modérée',
            ],
            [
                'type' => 'Thermique',
                'category' => 'Sécurité',
                'location' => 'Unité DAP/MAP - Four de Séchage',
                'raised_by' => 'Mohamed Tazi',
                'description' => 'Risque de brûlures thermiques lors des interventions sur le four de séchage (température > 200°C).',
                'gravity_index' => 4,
                'probability_index' => 2,
                'criticality' => 'Modérée',
            ],
            [
                'type' => 'Électrique',
                'category' => 'Sécurité',
                'location' => 'Poste de Transformation 60kV',
                'raised_by' => 'Ahmed Benali',
                'description' => 'Risque d\'électrocution lors des interventions sur le poste haute tension. Procédures de consignation à vérifier.',
                'gravity_index' => 5,
                'probability_index' => 1,
                'criticality' => 'Modérée',
            ],
            [
                'type' => 'Chimique',
                'category' => 'Exposition',
                'location' => 'Unité Production Ammoniac',
                'raised_by' => 'Fatima Zahra El Amrani',
                'description' => 'Risque d\'inhalation de NH3 en cas de fuite. Concentration létale possible en espace confiné.',
                'gravity_index' => 5,
                'probability_index' => 3,
                'criticality' => 'ÉLEVÉE',
            ],
        ];

        foreach ($risks as $riskData) {
            Risk::firstOrCreate(
                ['description' => $riskData['description']],
                $riskData
            );
        }

        $this->command->info('');
        $this->command->info('✅ Données OCP Jorf Lasfar insérées avec succès!');
        $this->command->info('');
        $this->command->info('👤 Comptes créés:');
        $this->command->info('   📧 admin@ocp.ma / password123 (Admin)');
        $this->command->info('   📧 hse.manager@ocp.ma / password123 (Admin HSE)');
        $this->command->info('   📧 technicien@ocp.ma / password123 (User)');
        $this->command->info('   📧 operateur@ocp.ma / password123 (User)');
        $this->command->info('');
        $this->command->info('🏭 ' . count($sites) . ' sites créés');
        $this->command->info('⚠️  ' . count($risks) . ' risques identifiés');
    }
}
