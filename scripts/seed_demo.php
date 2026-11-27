<?php
declare(strict_types=1);

/**
 * REPROLOG Synthetic Scientific Demo Seeder
 * Populates realistic synthetic scientific records with valid cryptographic hash chains.
 * NOTE: All records are synthetic demonstrations for software testing and evaluation.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Helpers' . DIRECTORY_SEPARATOR . 'functions.php';

spl_autoload_register(function (string $class) {
    $prefix = 'Reprolog\\';
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
    if (file_exists($file)) require_once $file;
});

use Reprolog\Core\Database;
use Reprolog\Services\ExperimentService;
use Reprolog\Services\IntegrityService;
use Reprolog\Models\Experiment;

echo "=== REPROLOG: Seeding Synthetic Scientific Research Records ===\n";

Database::ensureSchema(Database::getPdo());

// 1. Computational Biology Experiment
echo "Creating Experiment 1: Computational Biology...\n";
$exp1Result = ExperimentService::createExperiment([
    'title' => 'Structural Conformational Stability of SARS-CoV-2 Spike Glycoprotein Under Cryo-EM Simulation',
    'domain' => 'Computational Biology & Bioinformatics',
    'status' => 'completed',
    'short_description' => 'Synthetic all-atom molecular dynamics trajectory evaluating the receptor-binding domain (RBD) conformational flexibility in explicit solvent.',
    'research_objective' => 'Assess whether glycosylation masking alters RBD up/down equilibrium transition rates under physiological ionic strength.',
    'hypothesis' => 'N-glycan clustering at N165 and N234 thermodynamically stabilizes the open RBD conformation by forming transient steric barriers.',
    'dataset_name' => 'PDB 6VXX Cryo-EM Prefusion S-Protein',
    'dataset_version' => '2024-Release-A',
    'dataset_source_url' => 'https://doi.org/10.2210/pdb6vxx/pdb',
    'dataset_file_path' => 'storage/datasets/pdb6vxx_solvated.pdb',
    'dataset_description' => 'Trimeric spike ectodomain with modeled glycans and 150 mM NaCl neutralization in cubic periodic box.',
    'method_algorithm' => 'GROMACS Molecular Dynamics (CHARMM36m)',
    'method_version' => '2023.3-CUDA',
    'experimental_procedure' => '1. Steepest descent energy minimization (5000 steps). 2. NVT ensemble equilibration for 1 ns at 310.15 K. 3. NPT equilibration for 5 ns at 1.013 bar. 4. Unconstrained production run for 100 ns.',
    'scientific_assumptions' => 'Electrostatic interactions computed via Particle Mesh Ewald (PME) with 1.2 nm cutoff; LINCS algorithm constrains all hydrogen bonds.',
    'important_limitations' => 'Does not account for host cell transmembrane anchor interactions; simulation timescale limited to 100 ns.',
    'prog_language' => 'Python / C++',
    'runtime_version' => 'Python 3.11 / CUDA 12.2',
    'os_environment' => 'Ubuntu 22.04 LTS x86_64',
    'software_dependencies' => 'gromacs==2023.3, mdtraj==1.9.9, numpy==1.26.4',
    'hardware_info' => '2x NVIDIA RTX 4090 24GB, AMD Ryzen Threadripper 7960X 24-Core, 128GB DDR5',
    'computational_config' => [
        'integrator' => 'md-vv',
        'coulomb_type' => 'PME',
        'pme_order' => 4,
        'fourierspacing' => 0.12,
        'tcoupl' => 'V-rescale',
    ],
    'parameters' => [
        ['name' => 'temperature_kelvin', 'value' => '310.15', 'type' => 'float', 'unit' => 'K', 'description' => 'Physiological core temperature'],
        ['name' => 'time_step_fs', 'value' => '2.0', 'type' => 'float', 'unit' => 'fs', 'description' => 'Integration time step'],
        ['name' => 'production_steps', 'value' => '50000000', 'type' => 'int', 'unit' => 'steps', 'description' => 'Total integration steps'],
        ['name' => 'ionic_concentration', 'value' => '0.150', 'type' => 'float', 'unit' => 'M', 'description' => 'NaCl background concentration'],
    ],
    'result_summary' => 'Equilibrium trajectory verified RBD conformational stability with root-mean-square deviation converging at 0.24 nm after 42 ns.',
    'numerical_observations' => [
        ['metric' => 'Backbone RMSD Plateau', 'value' => '0.241', 'baseline' => '0.280', 'unit' => 'nm', 'notes' => 'Converged at t = 42 ns'],
        ['metric' => 'RBD Loop Peak RMSF', 'value' => '0.482', 'baseline' => '0.510', 'unit' => 'nm', 'notes' => 'Residues 470-490 flexible loop'],
        ['metric' => 'Solvent Accessible Surface', 'value' => '284.6', 'baseline' => '290.0', 'unit' => 'nm²', 'notes' => 'Mean over final 30 ns window'],
    ],
    'interpretation' => 'Observations support the hypothesis that steric exclusion by N-glycans at N165 and N234 restricts spontaneous closing transitions.',
    'results_limitations' => 'Conformational transitions beyond microsecond scales remain unsampled in this trajectory.',
    'research_notes' => 'Synthetic experiment record for REPROLOG demonstration. Corresponds to synthetic benchmark dataset.',
]);

// 2. Machine Learning Experiment
echo "Creating Experiment 2: Machine Learning Quantization...\n";
$exp2Result = ExperimentService::createExperiment([
    'title' => 'Empirical Verification of Post-Training Quantization Stability in 7B Parameter Dense Attention Models',
    'domain' => 'Machine Learning & AI Evaluation',
    'status' => 'in_progress',
    'short_description' => 'Synthetic benchmark evaluating zero-shot reasoning degradation under 4-bit activation-aware weight quantization (AWQ).',
    'research_objective' => 'Determine whether salient activation protection prevents severe perplexity collapse in mathematical reasoning tasks.',
    'hypothesis' => 'Protecting the top 1% salient weight channels according to input activation magnitude maintains 98% of full precision perplexity.',
    'dataset_name' => 'MMLU & GSM8k Evaluation Splits',
    'dataset_version' => 'v1.4',
    'dataset_source_url' => 'https://huggingface.co/datasets/cais/mmlu',
    'dataset_file_path' => 'data/benchmarks/mmlu_math_test.parquet',
    'dataset_description' => 'Curated 1,319 mathematical reasoning questions with canonical solutions.',
    'method_algorithm' => 'Activation-Aware Weight Quantization (AWQ)',
    'method_version' => 'v0.2.4',
    'experimental_procedure' => '1. Extract layer activations using 512 calibration sequences. 2. Calculate channel salience matrix. 3. Optimize per-group scaling factors. 4. Evaluate perplexity on holdout test set.',
    'scientific_assumptions' => 'Activation distributions on 512 calibration sequences are representative of evaluation domain distributions.',
    'important_limitations' => 'Batch size fixed at 1 during inference testing; multi-turn dialog stability not evaluated.',
    'prog_language' => 'Python',
    'runtime_version' => 'Python 3.12.3',
    'os_environment' => 'Linux 6.8.0-40-generic x86_64',
    'software_dependencies' => 'torch==2.4.0, transformers==4.44.0, autoawq==0.2.5, vllm==0.5.4',
    'hardware_info' => '1x NVIDIA H100 80GB SXM5, Intel Xeon Platinum 8480C',
    'computational_config' => [
        'group_size' => 128,
        'quant_bits' => 4,
        'zero_point' => true,
        'calibration_samples' => 512,
    ],
    'parameters' => [
        ['name' => 'group_size', 'value' => '128', 'type' => 'int', 'unit' => 'weights', 'description' => 'Quantization block size'],
        ['name' => 'bits', 'value' => '4', 'type' => 'int', 'unit' => 'bit', 'description' => 'Target bit-width for weights'],
        ['name' => 'salience_ratio', 'value' => '0.01', 'type' => 'float', 'unit' => '', 'description' => 'Top fraction of weights protected in FP16'],
        ['name' => 'seed', 'value' => '1337', 'type' => 'int', 'unit' => '', 'description' => 'Deterministic calibration seed'],
    ],
    'result_summary' => 'Initial 4-bit quantization completed with negligible perplexity degradation across 5 validation batches.',
    'numerical_observations' => [
        ['metric' => 'WikiText-2 Perplexity', 'value' => '5.42', 'baseline' => '5.31', 'unit' => 'PPL', 'notes' => 'FP16 baseline was 5.31'],
        ['metric' => 'GSM8k Zero-Shot Acc', 'value' => '68.2', 'baseline' => '69.1', 'unit' => '%', 'notes' => 'Delta within 0.9% margin'],
        ['metric' => 'VRAM Allocation', 'value' => '5.2', 'baseline' => '14.8', 'unit' => 'GB', 'notes' => '64.8% memory reduction'],
    ],
    'interpretation' => 'Channel-specific activation scaling effectively insulates outlier-sensitive attention heads from truncation errors.',
    'results_limitations' => 'Evaluation on GSM8k completed; MMLU humanities subsets pending completion.',
    'research_notes' => 'Synthetic benchmark record for demonstration purposes.',
]);

// 3. Update Experiment 1 to demonstrate versioning and hash chain continuity
echo "Updating Experiment 1 to v2 to test version history...\n";
ExperimentService::updateExperiment(
    $exp1Result['id'],
    [
        'title' => 'Structural Conformational Stability of SARS-CoV-2 Spike Glycoprotein Under Cryo-EM Simulation (Extended 150ns)',
        'domain' => 'Computational Biology & Bioinformatics',
        'status' => 'completed',
        'short_description' => 'Extended 150 ns all-atom molecular dynamics trajectory evaluating RBD up/down equilibrium transitions with additional solvent ions.',
        'research_objective' => 'Assess whether glycosylation masking alters RBD up/down equilibrium transition rates under physiological ionic strength over extended sampling windows.',
        'hypothesis' => 'N-glycan clustering at N165 and N234 thermodynamically stabilizes the open RBD conformation by forming transient steric barriers.',
        'dataset_name' => 'PDB 6VXX Cryo-EM Prefusion S-Protein',
        'dataset_version' => '2024-Release-B',
        'dataset_source_url' => 'https://doi.org/10.2210/pdb6vxx/pdb',
        'dataset_file_path' => 'storage/datasets/pdb6vxx_solvated_ext150.pdb',
        'dataset_description' => 'Trimeric spike ectodomain with modeled glycans and 150 mM NaCl neutralization in cubic periodic box.',
        'method_algorithm' => 'GROMACS Molecular Dynamics (CHARMM36m)',
        'method_version' => '2023.3-CUDA',
        'experimental_procedure' => 'Extended simulation from 100 ns checkpoint to 150 ns under identical thermodynamic ensemble parameters.',
        'scientific_assumptions' => 'Electrostatic interactions computed via Particle Mesh Ewald (PME) with 1.2 nm cutoff; LINCS algorithm constrains all hydrogen bonds.',
        'important_limitations' => 'Transmembrane bundle omitted.',
        'prog_language' => 'Python / C++',
        'runtime_version' => 'Python 3.11 / CUDA 12.2',
        'os_environment' => 'Ubuntu 22.04 LTS x86_64',
        'software_dependencies' => 'gromacs==2023.3, mdtraj==1.9.9, numpy==1.26.4',
        'hardware_info' => '2x NVIDIA RTX 4090 24GB, AMD Ryzen Threadripper 7960X 24-Core, 128GB DDR5',
        'computational_config' => [
            'integrator' => 'md-vv',
            'coulomb_type' => 'PME',
            'pme_order' => 4,
            'fourierspacing' => 0.12,
            'tcoupl' => 'V-rescale',
            'extended_ns' => 150,
        ],
        'parameters' => [
            ['name' => 'temperature_kelvin', 'value' => '310.15', 'type' => 'float', 'unit' => 'K', 'description' => 'Physiological core temperature'],
            ['name' => 'time_step_fs', 'value' => '2.0', 'type' => 'float', 'unit' => 'fs', 'description' => 'Integration time step'],
            ['name' => 'production_steps', 'value' => '75000000', 'type' => 'int', 'unit' => 'steps', 'description' => 'Extended to 75M steps'],
            ['name' => 'ionic_concentration', 'value' => '0.150', 'type' => 'float', 'unit' => 'M', 'description' => 'NaCl background concentration'],
        ],
        'result_summary' => 'Extended 150 ns trajectory confirmed convergence stability; RMSD variance stabilized at 0.238 nm.',
        'numerical_observations' => [
            ['metric' => 'Backbone RMSD Plateau', 'value' => '0.238', 'baseline' => '0.280', 'unit' => 'nm', 'notes' => 'Converged across 150 ns window'],
            ['metric' => 'RBD Loop Peak RMSF', 'value' => '0.478', 'baseline' => '0.510', 'unit' => 'nm', 'notes' => 'Persistent flexibility'],
            ['metric' => 'Solvent Accessible Surface', 'value' => '283.9', 'baseline' => '290.0', 'unit' => 'nm²', 'notes' => 'Stable hydration radius'],
        ],
        'interpretation' => 'Re-confirmed initial findings: glycan shielding consistently deters spontaneous down-state closure across prolonged sampling.',
        'results_limitations' => 'Millisecond timescale transitions still inaccessible without enhanced sampling methods.',
        'research_notes' => 'Synthetic extension record for demonstration.',
    ],
    'Extended trajectory from 100ns to 150ns and verified RMSD plateau stability.'
);

// 4. Computational Chemistry Experiment
echo "Creating Experiment 3: Computational Chemistry...\n";
$exp3Result = ExperimentService::createExperiment([
    'title' => 'Ensemble Docking and Free Energy Perturbation Analysis for Kinase Inhibitor Scaffolds',
    'domain' => 'Computational Chemistry & Drug Discovery',
    'status' => 'completed',
    'short_description' => 'Synthetic ligand-receptor affinity calculation comparing pyridine and pyrimidine central ring bioisosteres against EGFR kinase.',
    'research_objective' => 'Estimate relative binding free energy (ddG) shifts resulting from nitrogen atom substitution in the central heterocycle.',
    'hypothesis' => 'Introduction of a hydrogen-bond accepting nitrogen at position 3 increases binding affinity by -1.8 kcal/mol through interaction with Thr790.',
    'dataset_name' => 'ChEMBL EGFR Kinase Bioactivities (CHEMBL203)',
    'dataset_version' => 'v33',
    'dataset_source_url' => 'https://www.ebi.ac.uk/chembl/target_report_card/CHEMBL203/',
    'dataset_file_path' => 'data/ligands/kinase_series_a.sdf',
    'dataset_description' => 'Conformational ensemble of 24 congeneric kinase inhibitors with experimentally determined IC50 values.',
    'method_algorithm' => 'Bennett Acceptance Ratio (BAR) Molecular Dynamics FEP',
    'method_version' => 'OpenMM 8.1.1 + Perses',
    'experimental_procedure' => '16 alchemical lambda windows with 5 ns sampling per window in both solvated and complexed states.',
    'scientific_assumptions' => 'Alchemical transformations assume soft-core Lennard-Jones potential smoothly interpolates disappearing van der Waals singularities.',
    'important_limitations' => 'Cofactor ATP binding site assumed in inactive DFG-out conformation throughout calculation.',
    'prog_language' => 'Python',
    'runtime_version' => 'Python 3.11.8',
    'os_environment' => 'Debian 12 Bookworm x86_64',
    'software_dependencies' => 'openmm==8.1.1, perses==0.10.1, openmmforcefields==0.13.0',
    'hardware_info' => '4x NVIDIA A100 40GB, Dual AMD EPYC 7763',
    'computational_config' => [
        'lambda_windows' => 16,
        'sampling_per_window_ns' => 5.0,
        'fep_protocol' => 'dual-topology',
    ],
    'parameters' => [
        ['name' => 'lambda_schedule', 'value' => '16', 'type' => 'int', 'unit' => 'windows', 'description' => 'Alchemical transformation stages'],
        ['name' => 'temperature_kelvin', 'value' => '298.15', 'type' => 'float', 'unit' => 'K', 'description' => 'Standard laboratory assay temperature'],
        ['name' => 'pressure_bar', 'value' => '1.01325', 'type' => 'float', 'unit' => 'bar', 'description' => 'Atmospheric pressure constraint'],
    ],
    'result_summary' => 'Relative binding free energy shift calculated at ddG = -1.94 +/- 0.22 kcal/mol, corroborating synthetic potency increases.',
    'numerical_observations' => [
        ['metric' => 'Alchemical ddG', 'value' => '-1.94', 'baseline' => '-1.80', 'unit' => 'kcal/mol', 'notes' => 'Statistical error +/- 0.22'],
        ['metric' => 'Hysteresis Overlap', 'value' => '0.89', 'baseline' => '0.85', 'unit' => '', 'notes' => 'Bennett Acceptance Ratio overlap index'],
        ['metric' => 'Experimental Correlation R', 'value' => '0.92', 'baseline' => '0.80', 'unit' => '', 'notes' => 'Correlation with synthetic assay pIC50'],
    ],
    'interpretation' => 'Nitrogen substitution creates an optimal bridging water contact that stabilizes the inactive kinase conformation.',
    'results_limitations' => 'Receptor backbone flexibility was constrained beyond 8 Angstroms from the binding site.',
    'research_notes' => 'Synthetic benchmark record for demonstration.',
]);

// 5. Astrophysics Experiment
echo "Creating Experiment 4: Astrophysics Simulation...\n";
$exp4Result = ExperimentService::createExperiment([
    'title' => 'N-Body Smoothed Particle Hydrodynamics of Intermediate-Mass Black Hole Mergers in Dense Star Clusters',
    'domain' => 'Astrophysics & Cosmological Simulation',
    'status' => 'draft',
    'short_description' => 'High-resolution synthetic gravitational N-body simulation modeling intermediate-mass black hole (IMBH) inspiral dynamics in dense globular clusters.',
    'research_objective' => 'Determine whether stellar tidal disruption events during black hole inspiral generate detectable precursor electromagnetic signatures.',
    'hypothesis' => 'Hypervelocity stellar ejections precede gravitational wave coalescence by 1.2 to 2.4 Myr in clusters with central densities exceeding 10^5 solar masses per cubic parsec.',
    'dataset_name' => 'Plummer Sphere Cluster Initial Conditions (IC-400K)',
    'dataset_version' => 'v1.0',
    'dataset_source_url' => 'https://zenodo.org/record/sample-astrophysics-ic',
    'dataset_file_path' => 'data/simulations/plummer_ic_400k.hdf5',
    'dataset_description' => '400,000 equal-mass particle distribution with King concentration parameter W0 = 7.0.',
    'method_algorithm' => 'TreeSPH Gravitational Solver with Adaptive Softening',
    'method_version' => 'Gadget-4 Custom Fork',
    'experimental_procedure' => 'Run 400,000 particle simulation from t = 0 to t = 20 Myr with hierarchical Oct-Tree neighbor search and post-Newtonian 2.5PN corrections.',
    'scientific_assumptions' => 'Black holes treated as point masses with absorbing event horizons; relativistic periastron advance computed to 2.5PN order.',
    'important_limitations' => 'Stellar evolution and supernova mass-loss not coupled during the 20 Myr dynamic window.',
    'prog_language' => 'C / Python',
    'runtime_version' => 'GCC 13.2 / OpenMPI 4.1',
    'os_environment' => 'Rocky Linux 9.4 x86_64',
    'software_dependencies' => 'gadget4==custom, h5py==3.11.0, numpy==1.26.4',
    'hardware_info' => '16x Nodes (2x AMD EPYC 9654 96-Core per node, InfiniBand NDR 400Gbps)',
    'computational_config' => [
        'particle_count' => 400000,
        'softening_length_pc' => 0.005,
        'tree_opening_angle' => 0.65,
        'pn_order' => '2.5PN',
    ],
    'parameters' => [
        ['name' => 'imbh_mass_1', 'value' => '1000', 'type' => 'float', 'unit' => 'M_sun', 'description' => 'Primary black hole mass in solar masses'],
        ['name' => 'imbh_mass_2', 'value' => '250', 'type' => 'float', 'unit' => 'M_sun', 'description' => 'Secondary black hole mass in solar masses'],
        ['name' => 'cluster_core_radius', 'value' => '0.45', 'type' => 'float', 'unit' => 'pc', 'description' => 'Initial core radius'],
        ['name' => 'eta_courant', 'value' => '0.08', 'type' => 'float', 'unit' => '', 'description' => 'Courant timestep criterion'],
    ],
    'result_summary' => 'Initial simulation parameters staged; burn-in and Plummer equilibrium check confirmed stable relaxation.',
    'numerical_observations' => [
        ['metric' => 'Relaxation Time Tr', 'value' => '142.5', 'baseline' => '140.0', 'unit' => 'Myr', 'notes' => 'Core relaxation timescale'],
        ['metric' => 'Virial Ratio 2T/|U|', 'value' => '0.998', 'baseline' => '1.000', 'unit' => '', 'notes' => 'Virial equilibrium confirmed'],
    ],
    'interpretation' => 'Initial cluster distribution is dynamically relaxed and ready for binary injection phase.',
    'results_limitations' => 'Draft phase: binary injection trajectory not yet finalized.',
    'research_notes' => 'Synthetic demonstration record for REPROLOG.',
]);

// 6. Verify Global Ledger Immediately
echo "Verifying Global Cryptographic Ledger Chain...\n";
$verification = IntegrityService::verifyGlobalLedger();

echo "Verification Result: {$verification['status']}\n";
echo "Examined Events: {$verification['events_examined']}\n";
echo "Valid Events: {$verification['events_valid']}\n";
echo "Execution Duration: {$verification['execution_duration_ms']} ms\n";

if ($verification['status'] === 'VERIFIED') {
    echo "SUCCESS: All synthetic events form an unbroken SHA-256 cryptographic hash chain!\n";
} else {
    echo "WARNING: Verification failure detected: {$verification['failure_reason']}\n";
}

echo "=== Seeding Completed Successfully ===\n";
