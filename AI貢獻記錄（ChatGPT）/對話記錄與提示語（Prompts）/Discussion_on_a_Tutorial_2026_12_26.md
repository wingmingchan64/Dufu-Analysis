# Discussion on a Tutorial (2026/12/26)

I said:

A question for you. If I am to create a tutorial introducing the framework and explaining how it works, step by step with examples, what topics will you suggest that we should cover? Please bear in mind that its main target is readers with programming background, preferably with some backgound with languages and literature too.

---

AI said:

I would approach the tutorial rather differently from the existing technical documentation. The documentation describes the framework and its components; the tutorial should enable readers to discover the framework by working through a series of increasingly sophisticated examples.

Given your intended audience, I would assume familiarity with programming concepts such as trees, arrays, dictionaries, sets, functions and JSON, but not necessarily with textual scholarship, philology or traditional Chinese bibliography.

I would also distinguish between introducing the framework as a general computational framework for textual research and demonstrating its application to Du Fu. Du Fu provides the principal research material, but the framework itself should be the subject of the tutorial.

1. Proposed overall structure

I would divide the tutorial into six parts.

I
Foundations
From ordinary text to addressable text

II
Metadata
From addressable text to structured knowledge

III
Generation
From metadata instructions to reconstructed texts

IV
Multiple textual sources
From individual texts to a network of textual resources

V
Research applications
From structured data to textual research

VI
Extending the framework
From Du Fu to other textual corpora


The sequence is important. Each part should introduce a capability that becomes necessary because of a problem encountered in the preceding part.

Part I. Foundations: From ordinary text to addressable text

Chapter 1. What problems are we trying to solve?

I would begin with a short poem rather than an architectural diagram or a formal definition.

Introduce a few ordinary research tasks:

- Locating a particular character, word or passage.
- Attaching an annotation to a particular expression.
- Recording a textual variant found in another edition.
- Collecting interpretations from different scholars.
- Searching for comparable passages elsewhere in a corpus.

Show why an ordinary text file, although perfectly adequate for reading, does not by itself provide all the facilities needed for these tasks.

This chapter should establish the motivation for the framework before introducing its technical machinery.

Chapter 2. The canonical text （基準正文）

Topics:

- The distinction between a text, an edition and a canonical text.
- The purpose of establishing a common textual reference.
- Why a canonical text need not be the most authoritative edition.
- The role of the .txt source document.
- Editorial decisions concerning punctuation, character forms and textual divisions.

The important conceptual distinction here is that canonical is an operational designation within the framework, not necessarily a judgement about textual authority.

Chapter 3. The canonical text tree （基準正文樹）

Introduce the transformation from a linear text into a hierarchical data structure.

Source text

國破山河在，城春草木深。

<pre>
Document
  - Line 1
    - Segment 1
	  - 國
	  - 破
	  - 山
	  - 河
	  - 在  
	- Segment 2
	  - 城
	  - 春
	  - 草
	  - 木
	  - 深
</pre>

Simplified illustration of hierarchical text representation, omitting punctuation and anchor nodes.

Topics:

- Hierarchical representation of textual structure.
- Internal nodes and terminal nodes.
- Node identifiers and paths.
- Characters as individually addressable units.
- Representing poetry, prose and groups of poems.
- Generating JSON from source text.

For programmers, this chapter should be relatively straightforward. The more interesting question is why we choose a particular tree structure rather than how a tree works.

Chapter 4. The coordinate system （坐標系統）

This deserves a chapter of its own.

Topics:

- Document identifiers and poem identifiers.
- The relationship between coordinates and tree paths.
- Coordinate syntax and semantics.
- Locating individual characters and larger textual units.
- Range coordinates.
- Coordinate validation.
- Extracting text from coordinates.
- The distinction between a coordinate and the text it identifies.

I would introduce practical exercises such as:
Given a coordinate, retrieve the corresponding text. Given a passage, find its coordinate or coordinates.

This is where readers begin to appreciate that the framework is not merely a way of storing text in JSON.

Chapter 5. Searching and indexing

Introduce the distinction between the logical representation of text and the data structures used to search it efficiently.

Topics:

- Searching a tree directly.
- Character-to-coordinate indexes.
- Segment-to-coordinate indexes.
- Substring searches.
- Searching across documents.
- Searching across textual corpora.
- Retrieving contextual information from search results.

This chapter should conclude with a simple example of 以杜證杜: collecting all occurrences of a particular expression in Du Fu's poetry.

By this point, readers already have a useful research tool, even though metadata has not yet been introduced.

Part II. Metadata: From addressable text to structured knowledge

Chapter 6. What is textual metadata?

Begin with concrete examples rather than a comprehensive definition.

| Example | Semantic function |
|-----|-----|
| An explanation of a word | Annotation（注釋） |
| A different reading in another edition | Textual variant（異文） |
| A different character form | Variant character（異體字） |
| A scholar's assessment of a poem | Commentary（評論） |
| A poem quoted for comparison | Related textual material |
| A poem written by another author and included in a Du Fu edition | Appendix（附錄） |

The fundamental question is how information of different kinds can be associated with an existing text without modifying the canonical text itself.

Chapter 7. Scope and anchor（範圍與附着點）

I consider this one of the most important conceptual chapters in the tutorial.

Explain the distinction between:

- What a piece of metadata is about.
- Where that piece of metadata is attached.

<pre>
Scope: 感時
Anchor: 時(after which the annotation payload goes)

花濺淚
</pre>

Conceptual example: an annotation concerns 感時 and is attached after 時.

Topics:

- Scope as a textual referent.
- Anchor as an attachment point.
- Character-level, segment-level, line-level and document-level anchors.
- Why scope and anchor need not coincide.
- Multiple pieces of metadata concerning the same scope.
- Literal text versus coordinates as scope specifications.

Programmers should be able to understand the individual concepts easily, but their separation is something that may not occur naturally to someone unfamiliar with textual scholarship.

Chapter 8. Metadata markers and metadata instructions

Move from the conceptual model to the actual representation.

Topics:

- Metadata markers (mm markers).
- Embedding instructions in source documents.
- Identifying the target scope.
- Identifying the source of metadata.
- Semantic functions.
- Operations such as insertion, replacement and grafting.
- Generating metadata instruction trees.
- Validation of metadata instructions.

Here I would show actual source files and their corresponding generated JSON, rather than inventing simplified formats that readers would subsequently have to unlearn.

Chapter 9. Processing metadata

Introduce the engine that executes the instructions.

Topics:

- The canonical text tree as input.
- Metadata instructions as input.
- Processing order.
- Selecting semantic functions.
- Selecting textual sources.
- Generating a new tree.
- Preserving the canonical tree.
- Handling invalid or conflicting instructions.

This is the chapter where readers see the framework operating as a computational system rather than simply as a data model.

Part III. Generation: From metadata instructions to reconstructed texts

Chapter 10. Generating a textual edition
Use a small example from an actual edition of Du Fu's works.

Show the complete sequence:
Canonical text tree
基準正文樹

Metadata instructions

後設資料指令
    ↓ 
Metadata processing engine

Source selection · Semantic functions · Processing order

Generated text tree
生成正文樹
JSON


Markdown


HTML

The example should demonstrate how a text with its own readings, annotations and supplementary material can be generated from a common canonical reference.

Chapter 11. Textual variants and variant characters

Your recent work on 《杜工部集》 provides particularly good material for this chapter.

Topics:

- The operational distinction between 異文 and 異體字.
- The variant character dictionary.
- Character-type relationships versus individual character occurrences.
- Why normalization is not necessarily reversible.
- The two different mechanisms for processing variant characters.
- Selecting whether to include variant characters in the generated text.

For example:

Example: 奉贈韋左丞丈二十二韻

Textual variants remain unaffected by the selection of variant characters.Processing behaviour
Poetic text

Execute variant-character metadata instructions.


Titles, annotations and other strings

Retain the original character forms.

This example also illustrates a more general software engineering principle: a uniform interface does not require a unifor