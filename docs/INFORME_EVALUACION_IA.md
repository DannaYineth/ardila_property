# Informe de Evaluación Académica de Inteligencia Artificial (Módulo 9)

**Referencia académica:** Objetivo Específico 4 — Propuesta UTS `65-2026-273`

## 1. Principio de Rigor Científico
En cumplimiento estricto de la integridad académica, **este informe NO inventa resultados de campo ni afirma mejoras porcentuales no demostradas**. El sistema implementa la infraestructura completa del Módulo 9 (`evaluation_sessions`, `evaluation_results` y `AcademicEvaluationService`) para que los estudiantes y analistas de Ardila Property ejecuten el experimento comparativo real y obtengan métricas verificables.

## 2. Fórmulas Implementadas y Verificadas
Verificadas mediante pruebas automatizadas en `AcademicEvaluationTest`:
1. **Exactitud de extracción IA ($E_{IA}$):**
   $$E_{IA} = \left(\frac{\sum C_{correctos}}{\sum C_{evaluados}}\right) \times 100$$
2. **Reducción porcentual del tiempo ($R_T$):**
   $$R_T = \left(\frac{\bar{T}_{manual} - \bar{T}_{IA}}{\bar{T}_{manual}}\right) \times 100$$
3. **Reducción porcentual de errores ($R_E$):**
   $$R_E = \left(\frac{Err_{manual} - Err_{IA}}{Err_{manual}}\right) \times 100$$

Si algún denominador es `0`, el servicio retorna `null` y la interfaz despliega `N/A` evitando divisiones por cero.

## 3. Estado Actual de la Evaluación
- **Módulo operativo:** 100 % implementado y listo en `/evaluations` con una sesión piloto inicial creada sin datos fabricados.
- **Pendiente de ejecución de campo:**
  1. Configurar una API Key real (`OPENAI_API_KEY` o `GEMINI_API_KEY`) en `.env` (`AI_PROVIDER=openai|gemini`).
  2. Ejecutar el lote de casos de referencia verificados manualmente (*ground truth*) con analistas de Ardila Property bajo consentimiento informado (Ley 1581 de 2012).
  3. Registrar en `/evaluations` las mediciones pareadas (`manual` vs `ai_assisted`) para generar el informe final antes/después para sustentación UTS.
