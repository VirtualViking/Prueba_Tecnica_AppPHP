# Uso de IA

## 1. Herramientas que usé

Utilicé Claude, con el modelo Opus 5.5.

> **Nota:** para realizar prompts de ingeniería uso el idioma inglés con la IA, ya que su idioma base es el inglés.

## 2. Prompts principales

**Entender la prueba antes de empezar**

> Hey Claude, i will share a PDF with you, its an exercise i need to develop as a tecnical test for a developer internship, check the PDF, read it, confirm you understand what is asked, what to do, how to do it and the rules and instructions to follow, only confirm you get it all and no douts, after that we can continue with a work plan

**Planear el despliegue**

> Just to confirm, i want we deploy this app we building as i can get some extra points for it, i already have render where we deployed the project vice city app before, so we can try. I tell you this because i think we need to create a pipeline with probably some test for the deployment, and we already in Commit 3, and is 4, so i guess we need to add some extra archives with few remaining commits, please assess the situation and advice how to proceed

**Evitar que se pierdan las tareas en Render**

> check the page, regarding the deployment and your statement "Render's free plan with Docker and SQLite, knowing tasks are wiped whenever the app sleeps or restarts", any way we can do so the tasks are not wiped out? by wiped out you mean if i create a task in the page, it will disappear later when the server starts or is sleeping?

**Aclarar qué pasa con los datos de quien clona el proyecto**

> what about if another person fork the app repo on his machine and wants to run it? how they can be guaranted the task page will keep the data and tasks they have created before and want to create later? i assume i need to maintain render on from my side so their data dont lose every time the server restarts or sleeps, as you know this project needs a README.md to explain how to run the project in local

## 3. Qué ajusté o corregí, y por qué

No realice mayores ajustes a la información brindada por la IA, principalmente porque el proyecto que se hizo no es robusto y podía construirse con un CRUD lo cual la IA genera de manera correcta, pero si se revisa el código que esta generando y que hace ese código y donde lo implementa. Al ser un CRUD con funciones básicas se podía entender el código y aprobarse. 

Lo que considero importante en su uso es que, cuando la IA me advirtió que Render borraría las tareas guardadas en SQLite, no lo acepté y pregunté cómo evitarlo. La IA propuso Neon, que yo ya conocía de un proyecto anterior, y decidí usarlo para que los datos de la demo se conserven., al usar render cada reinicio o hibernación del servidor borraría cualquier dato creado por el usuario se borraría, porque render utiliza un sistema de archivos efímero, entonces utilice Neon como solución al problema ya que puede guardar los datos de la app en la nube de manera a parte de render, por ende no fue tanto lo que corregí o cambie de la IA, sino poder comprender lo que la solución demanda y el negocio necesita, y con el conocimiento previo en algunas tecnologías, poder darle a la IA el contexto correcto con la información relevante, básicamente un prompt correcto donde la IA genere lo que se requiere y haya menos probabilidades de que halucine y cometa errores.

Finalmente La IA escribió las consultas de `CONSULTAS.sql` y el archivo `QA.md`, que revisé y ajusté.
