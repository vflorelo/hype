[![DOI](https://zenodo.org/badge/813055311.svg)](https://doi.org/10.5281/zenodo.14960675)

# HyPE
Hypergeometric Protein domain Enrichment

Functional interpretation in the genomic era usually employs gene function prediction, gene ontology and pathway enrichment. For model organisms this is straightforward since annotations are readily available and gene ontologies have been curated extensively.

Non-model organisms do not have the same luck, due to the lack of sequence similarity, presence of alternative and novel pathways, as well as repurposing of existing pathways, gene ontologies might not accurately reflect the functions encoded in the proteins of non-model organisms.

Protein domains on the other hand, provide a robust, albeit more granular, framework for exploring gene functions.

There are readily available tools for gene enrichment analysis based on gene ontologies, however, the same is not true for protein domains.

Here we present HyPE (Hypergeometric Protein-domain Enrichment), a simple tool for performing genome-wide analysis of enrichment (or purification) of domains using the output of interproscan.

The use of protein domains offers some advantages over the use of gene ontologies, to name a few:

- Protein domains are easier to detect using standard tools like [InterProScan](https://www.ebi.ac.uk/interpro/), [Panther score](https://pantherdb.org/) and [PANNZER2](http://ekhidna2.biocenter.helsinki.fi/sanspanz/) 
- Protein domains do not depend on hierarchical classification schemes
- Protein domains are agnostic to the taxonomy and curation-level of a given organism

## Principle

Let's suppose the following scenario
- 1000 proteins were detected in an mass-spectrometry experiment
- 50 of those proteins were found to be overexpressed
- A conserved domain was found in 25 of the total proteins
- The same conserved domain was found in 10 of the overexpressed proteins

In such scenario:
> `[k, M, n, N] = [10, 1000, 25, 50]`
> 
> `k = 10` → Number of occurrences of domain in sub-set
> 
> `M = 1000` → Universe (total number of proteins)
> 
> `n = 25` → Number of occurrences of domain in universe
> 
> `N = 50` → Subset (number of sampled proteins)


HyPE calculates a 95%-confidence interval of finding at random that domain in the 50 sampled proteins, in the example above, such inteval is `[0..4]`.

Since the domain was found 10 times in the sampled set (50 proteins), it is clear that the domain is over-represented, the associated p-value for that over-representation is 7.25×10<sup>-8</sup> using the survival function for finding at least 10 occurrences of the domain.

## Multiple test correction and FDR

Since there will be hundreds if not thousands of conserved domains in the proteome, HyPE performs an independent hypergeometric test for each of them, then collects the p-values and performs a Benjamini/Hochberg correction for false discovery rate returning q-values to filter statistically significant overrepresented domains.

# Usage

HyPE is rather simple to use, here is a summary of the available options

|Command-line option|Default value|Description|Notes|Required|
|-------------------|-------------|-----------|-----|--------|
|`--tsv_file`||A tsv file with genome-wide InterProScan results||✓|
|`--bg_gene_list`||A plain text file containing the accession numbers of your background genome|See notes below|✓|
|`--sub_gene_list`||A plain text file containing a subset of genes to be tested||✓|
|`--run_mode`|"integrated"|Aggregates multiple domain sources into *IPR* accession numbers|Bypasses the annotation source option (see below)||
|`--ann_source`|"Pfam"|Keeps only domains from this source|Only valid with `--run_mode normal`||
|`--e_value`|1×10<sup>-3</sup>|Only include domains with e-values equal or smaller than this value|||
|`--p_value`|0.05|If the filtering criterion is p-value, only keep domains that are over-represented with p-values lower than this cutoff |Filtering by p-value is not recommended||
|`--q_value`|0.05|If the filtering criterion is q-value, only keep domains that are over-represented with q-values lower than this cutoff|||
|`--crit`|"q-value"|Indicates whether to use the q-value or the p-value for filtering||
|`--out_file`||The name of your output file||✓|

---

## Notes on annotation sources

> By default HyPE runs in "integrated mode" which means it takes the output of InterProScan and aggregates multiple sources of annotation using the integrated accession numbers of InterPro.
>
> For example, the following domains point to similar functional properties:
>
> - [cd00051](https://www.ebi.ac.uk/interpro/entry/cdd/CD00051/) (`--ann_source CDD`)
> - [PF13833](https://www.ebi.ac.uk/interpro/entry/pfam/PF13833/) (`--ann_source Pfam`)
> - [PF13202](https://www.ebi.ac.uk/interpro/entry/pfam/PF13202/) (`--ann_source Pfam`)
> - [SM00054](https://www.ebi.ac.uk/interpro/entry/smart/SM00054/) (`--ann_source SMART`)
>
> Thus, instead of running HyPE three times (one per annotation source), the user can run HyPE in integrated mode and those accession numbers will be aggregated into a single entry ([IPR002048](https://www.ebi.ac.uk/interpro/entry/InterPro/IPR002048/))
>
> There are pros and cons of using `--run_mode normal` or  `--run_mode integrated`, an advantage of using integrated searches is that the user will have more information from the results, however, not all domains have an associated integrated entry, thus, some results might be lost by using `--run_mode integrated`.
>
> Should the user decide to go for `--run_mode normal`, HyPE supports the following sources of annotation
> Available annotation sources:
> - CDD
> - Gene3D
> - PANTHER
> - Pfam
> - SMART
> - SUPERFAMILY

## Notes on the background gene list

> Perhaps this is the most important input of the HyPE program and it is related to the number of genes that are detected in an experiment (if there was an experiment at-all). If a user specifies a full proteome or full genome as the background, but not all of it was detected in the experiment, the p-values are artifically low because the hypergeometric distribution of the presence for a given domain, naturally *expects* a smaller number of occurrences (see table below), so, if the gene sub-set remains the same but the universe is not properly defined, the user be misinterpreting the results.
> 
> **Table 1** Effect of the background size on the detection of overrepresented functional domains while maintaining the gene-set list constant. The annotations correspond to functional domains present in the genome of *Perkinsus chesapeaki* ATCC 50807, the background corresponds to different randomly selected genes, and the gene-set corresponds to genes with tandem duplications. As the background gene list increases (first column), the number of overrepresented domains also increases (second column). The least significant domain using a large background set (IPR000668) is not even detected when using a small background set (columns 3-5). The most significant domain (IPR036259) is found in all instances, however, the q-values change drastically.
>
> |BG size|Domains found|  p-value| q-value|interval|  p-value|  q-value|interval|
> |------:|------------:|--------:|-------:|:------:|--------:|--------:|:------:|
> |       |             |IPR000668|        |        |IPR036259|         |        |
> |   5000|           22|      N/A|     N/A|     N/A|7.468E-17|1.244E-13|[69, 92]|
> |  10000|          112|      N/A|     N/A|     N/A|4.248E-33|1.238E-29|[39, 62]|
> |  15000|          207| 5.10E-04|1.55E-02|[10, 25]|8.725E-35|3.122E-31|[32, 55]|
> |  20000|          223| 1.63E-03|3.11E-02|[11, 26]|3.749E-38|1.523E-34|[28, 50]|
> |  45000|          232| 1.63E-03|3.60E-02|[11, 26]|5.487E-40|2.401E-36|[25, 47]|
> |  29997|          232| 2.26E-03|4.38E-02|[11, 26]|7.786E-41|3.486E-37|[24, 45]|

# Setup

## Requirements

- Python3
- [pandas](https://pandas.pydata.org/docs/getting_started/index.html)
- [numpy](https://numpy.org/install/)
- [scipy](https://scipy.org/install/)
- [statsmodels](https://www.statsmodels.org/stable/index.html)

## Installation

Clone the repository and put the hype directory in your `${PATH}` variable, change the permissions of `hype.py` if needed.

```bash
chmod 775 hype.py
```

## Test run

If you have all the dependencies installed, you should be able to run hype with the files provided in the [example](example) directory

```bash
hype.py \
  --tsv_file example.ipr.tsv \
  --bg_gene_list example.full.idlist \
  --sub_gene_list example.set.idlist \
  --out_file example.hype.tsv
```