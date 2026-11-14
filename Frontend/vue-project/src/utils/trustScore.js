export const STANDARD_TRUST_SCORE_MAX = 180;

export function getTrustScore(est) {
  if (!est) return 0;
  if (typeof est.trust_score === 'number') return est.trust_score;
  const logs = est.trust_logs || [];
  return logs
    .filter((log) => log.is_active)
    .reduce((sum, log) => sum + (Number(log.points) || 0), 0);
}

export function getTrustScoreMax(scoreOrBreakdown = 0) {
  if (Array.isArray(scoreOrBreakdown)) {
    const total = scoreOrBreakdown.reduce((acc, item) => acc + (Number(item.maxPoints) || 0), 0);
    return Math.max(STANDARD_TRUST_SCORE_MAX, total);
  }

  return Math.max(STANDARD_TRUST_SCORE_MAX, Number(scoreOrBreakdown) || 0);
}
